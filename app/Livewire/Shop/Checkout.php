<?php

namespace App\Livewire\Shop;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Mail\ReceiptMail;
use Illuminate\Support\Facades\Mail;

class Checkout extends Component
{
    public $paymentMethod = 'card'; // Valeur par défaut
    
    public function mount()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
    }

    // Méthode pour déboguer le changement de méthode de paiement
    public function updatedPaymentMethod($value)
    {
        \Log::info('Payment method updated to: ' . $value);
        $this->paymentMethod = $value;
    }

    public function placeOrder()
    {
        \Log::info('placeOrder method called');
        
        $cart = session('cart', []);
        if (empty($cart)) {
            \Log::info('Cart is empty');
            session()->flash('error', 'Panier vide');
            return;
        }

        \Log::info('Cart contents: ', $cart);

        try {
            $orderNumber = null;
            
            DB::transaction(function () use ($cart, &$orderNumber) {
                // Générer un numéro de commande unique
                $orderNumber = Order::generateOrderNumber();
                
                // Déterminer le statut de paiement selon la méthode
                $paymentStatus = 'pending';
                $orderStatus = 'pending';
                
                if ($this->paymentMethod === 'cash') {
                    $paymentStatus = 'pending'; // En cours pour les paiements cash
                    $orderStatus = 'pending';
                } else {
                    $paymentStatus = 'paid'; // Payé pour cartes/PayPal
                    $orderStatus = 'processing';
                }
                
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => $orderNumber,
                    'total_amount' => 0,
                    'status' => $orderStatus,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $this->paymentMethod,
                    'shipping_address' => 'Adresse de livraison à définir',
                    'billing_address' => 'Adresse de facturation à définir',
                ]);

                $total = 0;
                foreach ($cart as $pid => $data) {
                    // Gérer les deux formats de panier
                    if (is_array($data)) {
                        // Nouveau format
                        $qty = $data['quantity'] ?? 1;
                    } else {
                        // Ancien format
                        $qty = $data;
                    }
                    $p = Product::lockForUpdate()->findOrFail($pid);
                    
                    if ($p->stock < $qty) {
                        throw new \Exception('Stock insuffisant: ' . $p->name);
                    }
                    
                    $lineTotal = $p->price * $qty;
                    $total += $lineTotal;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $pid,
                        'quantity' => $qty,
                        'price' => $p->price,
                        'total' => $lineTotal
                    ]);
                    
                    $p->decrement('stock', $qty);
                }
                
                $order->update([
                    'total_amount' => $total,
                    'status' => $orderStatus,
                    'payment_status' => $paymentStatus
                ]);
                
                // Générer automatiquement la facture SEULEMENT si le paiement est immédiatement confirmé
                if ($paymentStatus === 'paid') {
                    $invoice = $this->generateInvoice($order);
                    
                    // Envoyer le reçu par email (queue) avec délai pour éviter les limites de rate
                    try {
                        // Ajouter un délai de 5 secondes pour éviter "too many emails per second"
                        Mail::to($order->user->email)
                            ->later(now()->addSeconds(5), new ReceiptMail($invoice));
                        \Log::info('Receipt email queued with delay for order: ' . $orderNumber);
                    } catch (\Exception $mailException) {
                        \Log::warning('Failed to queue receipt email: ' . $mailException->getMessage());
                        // Continue le processus même si l'email échoue
                    }
                } else {
                    \Log::info('Order created but payment pending, no invoice generated yet: ' . $orderNumber);
                }
                
                session()->forget('cart');
            });

            // Utiliser SweetAlert2 pour afficher le message de succès
            \Log::info('Order placed successfully: ' . $orderNumber);
            
            $successMessage = 'Commande #' . $orderNumber . ' validée avec succès !';
            
            if ($this->paymentMethod === 'cash') {
                $successMessage .= ' Paiement à la livraison confirmé.';
            }
            
            // Afficher le toastr immédiatement
            $this->dispatch('show-toastr', [
                'type' => 'success',
                'message' => $successMessage
            ]);
            
            // Session flash message pour affichage après redirection
            session()->flash('success', $successMessage);
            
            // Redirection après délai pour voir le toastr
            $this->dispatch('redirect-to', ['url' => route('shop.index')]);
            
        } catch (\Exception $e) {
            // Utiliser SweetAlert2 pour afficher l'erreur
            \Log::error('Error in placeOrder: ' . $e->getMessage());
            $this->dispatch('show-toastr', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Génère automatiquement une facture pour une commande
     */
    private function generateInvoice(Order $order)
    {
        $user = $order->user;
        
        return Invoice::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone ?? null,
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
            'notes' => 'Reçu généré automatiquement après commande #' . $order->order_number,
            'terms_conditions' => 'Merci de votre confiance.',
            'shipping_address' => $order->shipping_address,
            'shipping_country' => "Côte d'Ivoire",
        ]);
    }

    public function render()
    {
        $cart = session('cart', []);
        $cartItems = collect($cart)->map(function ($data, $pid) {
            $p = Product::find($pid);
            if (!$p) return null;
            
            // Gérer les deux formats de panier
            if (is_array($data)) {
                // Nouveau format
                $qty = $data['quantity'] ?? 1;
            } else {
                // Ancien format
                $qty = $data;
            }
            
            return ['p' => $p, 'qty' => $qty, 'total' => $qty * $p->price];
        })->filter();
        
        $total = $cartItems->sum('total');

        return view('livewire.shop.checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }
}
