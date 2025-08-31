<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Courier;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            // Admins voient toutes les commandes
            $query = Order::with(['user', 'courier']);
        } else {
            // Clients voient seulement leurs commandes
            $query = Order::with(['user', 'courier'])->where('user_id', $user->id);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);
        $couriers = Courier::where('availability', true)->get();

        return view('admin.orders.index', compact('orders', 'couriers'));
    }

    public function create()
    {
        $user = auth()->user();
        
        // Seuls les admins peuvent créer des commandes
        if (!$user->hasRole('admin')) {
            return redirect()->route('shop.index')->with('error', 'Accès non autorisé. Seuls les administrateurs peuvent créer des commandes.');
        }
        
        $couriers = Courier::where('availability', true)->get();
        $users = \App\Models\User::all();
        return view('admin.orders.create', compact('couriers', 'users'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Seuls les admins peuvent créer des commandes
        if (!$user->hasRole('admin')) {
            return redirect()->route('shop.index')->with('error', 'Accès non autorisé.');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'order_number' => 'required|string|unique:orders',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'courier_id' => 'nullable|exists:couriers,id',
            'notes' => 'nullable|string',
        ]);

        Order::create($request->all());

        return redirect()->route('admin.orders.index')->with('success', 'Commande créée avec succès');
    }

    public function show(Order $order)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur peut voir cette commande
        if (!$user->hasRole('admin') && $order->user_id !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }
        
        $order->load(['user', 'courier', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $user = auth()->user();
        
        // Seuls les admins peuvent éditer des commandes
        if (!$user->hasRole('admin')) {
            return redirect()->route('shop.index')->with('error', 'Accès non autorisé.');
        }
        
        $couriers = Courier::where('availability', true)->get();
        $users = \App\Models\User::all();
        return view('admin.orders.edit', compact('order', 'couriers', 'users'));
    }

    public function update(Request $request, Order $order)
    {
        $user = auth()->user();
        
        // Seuls les admins peuvent mettre à jour des commandes
        if (!$user->hasRole('admin')) {
            return redirect()->route('shop.index')->with('error', 'Accès non autorisé.');
        }
        
        $request->validate([
            'order_number' => 'required|string|unique:orders,order_number,' . $order->id,
            'user_id' => 'required|exists:users,id',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_method' => 'required|string',
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'shipping_address' => 'required|string',
            'courier_id' => 'nullable|exists:couriers,id',
            'notes' => 'nullable|string',
        ]);

        // Vérifier si le statut de paiement change vers "paid"
        $wasUnpaid = $order->payment_status !== 'paid';
        $becomingPaid = $request->payment_status === 'paid';
        
        // Mettre à jour la commande
        $order->update($request->all());

        // Si le paiement devient "payé" et qu'il n'y a pas encore de facture, la générer
        if ($wasUnpaid && $becomingPaid && !$order->invoice) {
            $invoice = $this->generateInvoiceForOrder($order);
            
            // Envoyer le reçu par email avec la facture nouvellement créée
            if ($invoice && $invoice->order) {
                try {
                    \Mail::to($order->user->email)
                        ->later(now()->addSeconds(5), new \App\Mail\ReceiptMail($invoice));
                    \Log::info('Receipt email queued for order: ' . $order->order_number);
                } catch (\Exception $mailException) {
                    \Log::warning('Failed to queue receipt email: ' . $mailException->getMessage());
                }
            } else {
                \Log::error('Failed to generate invoice for order: ' . $order->order_number);
            }
        }

        // Synchroniser le reçu lié si présent
        $invoice = $order->fresh()->invoice; // Recharger la relation
        if ($invoice) {
            // payment_status prime pour payé/remboursé
            if ($order->payment_status === 'paid') {
                $invoice->markAsPaid();
            } elseif ($order->payment_status === 'refunded') {
                $invoice->markAsRefunded();
            } else {
                // Sinon mapper le statut de commande vers le statut de reçu
                switch ($order->status) {
                    case 'processing':
                        $invoice->markAsProcessing();
                        break;
                    case 'shipped':
                        $invoice->markAsShipped();
                        break;
                    case 'delivered':
                        $invoice->markAsDelivered();
                        break;
                    case 'cancelled':
                        $invoice->markAsCancelled();
                        break;
                    case 'pending':
                        $invoice->update(['status' => 'pending']);
                        break;
                }
            }
        }

        $message = $wasUnpaid && $becomingPaid ? 
            'Commande mise à jour avec succès. Facture générée et reçu envoyé par email.' : 
            'Commande mise à jour avec succès';

        return redirect()->route('admin.orders.index')->with('success', $message);
    }

    public function destroy(Order $order)
    {
        $user = auth()->user();
        
        // Seuls les admins peuvent supprimer des commandes
        if (!$user->hasRole('admin')) {
            return redirect()->route('shop.index')->with('error', 'Accès non autorisé.');
        }
        
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Commande supprimée avec succès');
    }

    public function assignCourier(Request $request, Order $order)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id',
        ]);

        $order->update(['courier_id' => $request->courier_id]);

        return response()->json(['success' => true, 'message' => 'Coursier assigné avec succès']);
    }

    /**
     * Générer une facture pour une commande payée
     */
    private function generateInvoiceForOrder(Order $order)
    {
        try {
            $invoice = \App\Models\Invoice::create([
                'invoice_number' => 'INV-' . now()->format('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'customer_name' => $order->user->name,
                'customer_email' => $order->user->email,
                'customer_phone' => $order->user->phone ?? '',
                'customer_address' => $order->shipping_address,
                'customer_city' => 'Abidjan',
                'customer_postal_code' => '225',
                'customer_country' => "Côte d'Ivoire",
                'company_name' => 'Arvea',
                'company_address' => "Abidjan, Côte d'Ivoire",
                'company_phone' => '+225 27 22 49 56 78',
                'company_email' => 'contact@arvea.ci',
                'company_website' => 'www.arvea.ci',
                'subtotal' => $order->total_amount,
                'tax_amount' => 0,
                'shipping_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => $order->total_amount,
                'currency' => 'XOF',
                'status' => 'paid',
                'issue_date' => now(),
                'notes' => 'Reçu généré automatiquement après validation du paiement - Commande #' . $order->order_number,
                'terms_conditions' => 'Merci de votre confiance.',
                'shipping_address' => $order->shipping_address,
                'shipping_country' => "Côte d'Ivoire",
            ]);

            \Log::info('Invoice generated for order: ' . $order->order_number . ', Invoice ID: ' . $invoice->id);
            
            return $invoice;
        } catch (\Exception $e) {
            \Log::error('Failed to generate invoice for order: ' . $order->order_number . '. Error: ' . $e->getMessage());
            return null;
        }
    }
}
