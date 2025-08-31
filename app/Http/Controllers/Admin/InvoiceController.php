<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Affiche la liste des factures
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['order', 'user']);

        // Filtrer par utilisateur si ce n'est pas un admin
        if (!auth()->user()->hasRole('admin')) {
            $query->where('user_id', auth()->id());
        }

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('customer')) {
            $query->where('customer_name', 'like', '%' . $request->customer . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->customer . '%');
        }

        if ($request->filled('date_from')) {
            $query->where('issue_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('issue_date', '<=', $request->date_to);
        }

        $invoices = $query->latest()->paginate(15);

        // Statistiques (seulement pour les admins)
        $stats = null;
        if (auth()->user()->hasRole('admin')) {
            $stats = [
                'total' => Invoice::count(),
                'pending' => Invoice::pending()->count(),
                'paid' => Invoice::paid()->count(),
                'processing' => Invoice::processing()->count(),
                'shipped' => Invoice::shipped()->count(),
                'delivered' => Invoice::delivered()->count(),
                'cancelled' => Invoice::cancelled()->count(),
                'refunded' => Invoice::refunded()->count(),
                'total_amount' => Invoice::sum('total_amount'),
                'paid_amount' => Invoice::paid()->sum('total_amount'),
            ];
        }

        return view('admin.invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        // Pour la création manuelle de factures, on n'a pas besoin de commandes
        return view('admin.invoices.create');
    }

    /**
     * Crée une nouvelle facture
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_address' => 'required|string',
            'customer_city' => 'required|string|max:255',
            'customer_postal_code' => 'nullable|string|max:255',
            'customer_country' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_address' => 'required|string',
            'company_phone' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'company_website' => 'nullable|url|max:255',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'shipping_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'issue_date' => 'required|date',
            'notes' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
        ]);

        // Calculer le total
        $total = $validated['subtotal'] + 
                ($validated['tax_amount'] ?? 0) + 
                ($validated['shipping_amount'] ?? 0) - 
                ($validated['discount_amount'] ?? 0);
        
        $validated['total_amount'] = $total;
        $validated['status'] = 'pending';
        $validated['user_id'] = auth()->id();

        $invoice = Invoice::create($validated);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Reçu créé avec succès.');
    }

    /**
     * Affiche une facture spécifique
     */
    public function show(Invoice $invoice)
    {
        // Vérifier que l'utilisateur connecté peut voir cette facture
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('customer') && $invoice->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $invoice->load(['order.items.product', 'order.courier', 'user']);
        
        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Invoice $invoice)
    {
        $couriers = Courier::orderBy('name')->pluck('name', 'id');
        return view('admin.invoices.edit', compact('invoice', 'couriers'));
    }

    /**
     * Met à jour une facture
     */
    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_address' => 'required|string',
            'customer_city' => 'required|string|max:255',
            'customer_postal_code' => 'nullable|string|max:255',
            'customer_country' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_address' => 'required|string',
            'company_phone' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'company_website' => 'nullable|url|max:255',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'shipping_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'issue_date' => 'required|date',
            'notes' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'shipping_country' => 'nullable|string|max:255',
            'courier_id' => 'nullable|exists:couriers,id',
        ]);

        // Calculer le total
        $total = $validated['subtotal'] + 
                ($validated['tax_amount'] ?? 0) + 
                ($validated['shipping_amount'] ?? 0) - 
                ($validated['discount_amount'] ?? 0);
        
        $validated['total_amount'] = $total;

        $invoice->update($validated);

        // Mise à jour du livreur sur la commande liée
        if ($request->filled('courier_id') && $invoice->order) {
            $invoice->order->courier_id = $request->courier_id;
            $invoice->order->save();
        }

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Reçu mis à jour avec succès.');
    }

    /**
     * Supprime une facture
     */
    public function destroy(Invoice $invoice)
    {
        // Supprimer le fichier PDF s'il existe
        if ($invoice->pdf_path && Storage::disk('public')->exists($invoice->pdf_path)) {
            Storage::disk('public')->delete($invoice->pdf_path);
        }

        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Facture supprimée avec succès.');
    }

    /**
     * Génère le PDF de la facture
     */
    public function generatePdf(Invoice $invoice)
    {
        $invoice->load(['order.items.product', 'order.courier', 'user']);

        $pdf = PDF::loadView('admin.invoices.pdf', compact('invoice'));
        
        // Générer le nom du fichier
        $filename = "facture-{$invoice->invoice_number}.pdf";
        $path = "invoices/{$filename}";

        // Sauvegarder le PDF
        Storage::disk('public')->put($path, $pdf->output());

        // Mettre à jour le chemin dans la base de données
        $invoice->update(['pdf_path' => $path]);

        return response()->json([
            'success' => true,
            'pdf_url' => $invoice->pdf_url,
            'message' => 'PDF généré avec succès'
        ]);
    }

    /**
     * Télécharge le PDF de la facture
     */
    public function downloadPdf(Invoice $invoice)
    {
        // Vérifier que l'utilisateur connecté peut télécharger cette facture
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('customer') && $invoice->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        // Toujours régénérer pour garantir des données à jour
        $this->generatePdf($invoice);
        $invoice->refresh();

        return Storage::disk('public')->download($invoice->pdf_path);
    }

    /**
     * Télécharge le PDF de la facture (alias pour la route)
     */
    public function download(Invoice $invoice)
    {
        return $this->downloadPdf($invoice);
    }

    /**
     * Marque une facture comme envoyée
     */
    public function markAsSent(Invoice $invoice)
    {
        // Vérifier que l'utilisateur connecté peut modifier cette facture
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('customer') && $invoice->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $invoice->markAsSent();

        return redirect()->back()->with('success', 'Facture marquée comme envoyée.');
    }

    /**
     * Marquer comme payée
     */
    public function markAsPaid(Invoice $invoice)
    {
        // Vérification des permissions
        if (!auth()->user()->hasRole('admin') && $invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $invoice->markAsPaid();

        // Sync commande: paiement validé => payment_status paid, statut processing si non annulée
        if ($invoice->order) {
            $invoice->order->payment_status = 'paid';
            if ($invoice->order->status !== 'cancelled' && $invoice->order->status !== 'delivered') {
                $invoice->order->status = 'processing';
            }
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Reçu marqué comme payé avec succès.');
    }

    /**
     * Marquer comme en traitement
     */
    public function markAsProcessing(Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $invoice->markAsProcessing();

        if ($invoice->order) {
            $invoice->order->status = 'processing';
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Reçu marqué comme en traitement.');
    }

    /**
     * Marquer comme expédié
     */
    public function markAsShipped(Request $request, Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'tracking_number' => 'nullable|string|max:255',
            'carrier' => 'nullable|string|max:255',
        ]);

        $invoice->markAsShipped(
            $request->tracking_number,
            $request->carrier
        );

        if ($invoice->order) {
            $invoice->order->status = 'shipped';
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Reçu marqué comme expédié avec succès.');
    }

    /**
     * Marquer comme livré
     */
    public function markAsDelivered(Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $invoice->markAsDelivered();

        if ($invoice->order) {
            $invoice->order->status = 'delivered';
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Reçu marqué comme livré avec succès.');
    }

    /**
     * Marquer comme remboursé
     */
    public function markAsRefunded(Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $invoice->markAsRefunded();

        if ($invoice->order) {
            $invoice->order->payment_status = 'refunded';
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Reçu marqué comme remboursé avec succès.');
    }

    /**
     * Marque une facture comme annulée
     */
    public function markAsCancelled(Invoice $invoice)
    {
        // Vérifier que l'utilisateur connecté peut modifier cette facture
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('customer') && $invoice->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $invoice->markAsCancelled();

        if ($invoice->order) {
            $invoice->order->status = 'cancelled';
            $invoice->order->save();
        }

        return redirect()->back()->with('success', 'Facture marquée comme annulée.');
    }

    /**
     * Affiche les factures en retard
     */
    public function overdue()
    {
        $invoices = Invoice::overdue()
            ->with(['order', 'user'])
            ->latest('created_at')
            ->paginate(15);

        return view('admin.invoices.overdue', compact('invoices'));
    }

    /**
     * Exporte les factures en CSV
     */
    public function export(Request $request)
    {
        $query = Invoice::with(['order', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('issue_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('issue_date', '<=', $request->date_to);
        }

        $invoices = $query->get();

        $filename = 'factures-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($invoices) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'Numéro Facture',
                'Client',
                'Email',
                'Montant Total',
                'Statut',
                'Date Émission',
                'Date Échéance',
                'Date Paiement'
            ]);

            // Données
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->customer_name,
                    $invoice->customer_email,
                    $invoice->formatted_total,
                    $invoice->status_text,
                    $invoice->issue_date ? $invoice->issue_date->format('d/m/Y') : '',
                    $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
