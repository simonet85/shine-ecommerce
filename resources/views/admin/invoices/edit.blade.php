<x-layouts.admin>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Modifier Reçu #{{ $invoice->invoice_number }}</h1>
            <a href="{{ route('admin.invoices.show', $invoice) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>
        </div>

        <form action="{{ route('admin.invoices.update', $invoice) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Informations client -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-user text-blue-600"></i>
                    Informations Client
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $invoice->customer_name) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('customer_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', $invoice->customer_email) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('customer_email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $invoice->customer_phone) }}" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('customer_phone')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="customer_country" class="block text-sm font-medium text-gray-700 mb-1">Pays *</label>
                        <input type="text" id="customer_country" name="customer_country" value="{{ old('customer_country', $invoice->customer_country) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('customer_country')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse *</label>
                        <textarea id="customer_address" name="customer_address" rows="3" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('customer_address', $invoice->customer_address) }}</textarea>
                        @error('customer_address')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="customer_city" class="block text-sm font-medium text-gray-700 mb-1">Ville *</label>
                        <input type="text" id="customer_city" name="customer_city" value="{{ old('customer_city', $invoice->customer_city) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('customer_city')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    
                </div>
            </div>

            <!-- Informations de livraison -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-truck text-green-600"></i>
                    Informations de Livraison
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse de Livraison (adresse du client)</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('shipping_address', $invoice->shipping_address ?? $invoice->customer_address) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Par défaut, nous utilisons l'adresse du client.</p>
                        @error('shipping_address')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="shipping_country" class="block text-sm font-medium text-gray-700 mb-1">Pays de livraison</label>
                        <input type="text" id="shipping_country" name="shipping_country" value="{{ old('shipping_country', $invoice->shipping_country ?? 'Côte d\'Ivoire') }}" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('shipping_country')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="courier_id" class="block text-sm font-medium text-gray-700 mb-1">Livreur</label>
                        <select id="courier_id" name="courier_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Sélectionner un livreur --</option>
                            @foreach(($couriers ?? []) as $id => $name)
                                <option value="{{ $id }}" {{ old('courier_id', optional($invoice->order)->courier_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('courier_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informations entreprise -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-building text-green-600"></i>
                    Informations Entreprise
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-1">Nom de l'entreprise *</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $invoice->company_name) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('company_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                        <input type="text" id="company_phone" name="company_phone" value="{{ old('company_phone', $invoice->company_phone) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('company_phone')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" id="company_email" name="company_email" value="{{ old('company_email', $invoice->company_email) }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('company_email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="company_website" class="block text-sm font-medium text-gray-700 mb-1">Site web</label>
                        <input type="url" id="company_website" name="company_website" value="{{ old('company_website', $invoice->company_website) }}" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('company_website')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="company_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse *</label>
                        <textarea id="company_address" name="company_address" rows="3" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('company_address', $invoice->company_address) }}</textarea>
                        @error('company_address')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Détails du reçu -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-receipt text-purple-600"></i>
                    Détails du Reçu
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut *</label>
                        <select id="status" name="status" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="pending" {{ old('status', $invoice->status) === 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="paid" {{ old('status', $invoice->status) === 'paid' ? 'selected' : '' }}>Payée</option>
                            <option value="processing" {{ old('status', $invoice->status) === 'processing' ? 'selected' : '' }}>En traitement</option>
                            <option value="shipped" {{ old('status', $invoice->status) === 'shipped' ? 'selected' : '' }}>Expédiée</option>
                            <option value="delivered" {{ old('status', $invoice->status) === 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ old('status', $invoice->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            <option value="refunded" {{ old('status', $invoice->status) === 'refunded' ? 'selected' : '' }}>Remboursée</option>
                        </select>
                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-1">Date de commande *</label>
                        <input type="datetime-local" id="issue_date" name="issue_date" value="{{ old('issue_date', $invoice->issue_date ? (\Carbon\Carbon::parse($invoice->issue_date)->format('Y-m-d\TH:i')) : '') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('issue_date')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="currency" class="block text-sm font-medium text-gray-700 mb-1">Devise *</label>
                        <select id="currency" name="currency" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="XOF" {{ old('currency', $invoice->currency) === 'XOF' ? 'selected' : '' }}>XOF (FCFA)</option>
                            <option value="EUR" {{ old('currency', $invoice->currency) === 'EUR' ? 'selected' : '' }}>EUR</option>
                            <option value="USD" {{ old('currency', $invoice->currency) === 'USD' ? 'selected' : '' }}>USD</option>
                        </select>
                        @error('currency')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                    <div>
                        <label for="subtotal" class="block text-sm font-medium text-gray-700 mb-1">Sous-total *</label>
                        <input type="number" id="subtotal" name="subtotal" value="{{ old('subtotal', $invoice->subtotal) }}" step="0.01" min="0" required class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('subtotal')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="tax_amount" class="block text-sm font-medium text-gray-700 mb-1">Taxes</label>
                        <input type="number" id="tax_amount" name="tax_amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" step="0.01" min="0" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('tax_amount')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="shipping_amount" class="block text-sm font-medium text-gray-700 mb-1">Livraison</label>
                        <input type="number" id="shipping_amount" name="shipping_amount" value="{{ old('shipping_amount', $invoice->shipping_amount) }}" step="0.01" min="0" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('shipping_amount')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="discount_amount" class="block text-sm font-medium text-gray-700 mb-1">Remise</label>
                        <input type="number" id="discount_amount" name="discount_amount" value="{{ old('discount_amount', $invoice->discount_amount) }}" step="0.01" min="0" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('discount_amount')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex justify-between items-center text-lg font-semibold">
                        <span>Total:</span>
                        <span id="total_amount_display">{{ number_format($invoice->total_amount, 0, ',', ' ') }} {{ $invoice->currency }}</span>
                    </div>
                </div>
            </div>

            <!-- Notes et conditions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-sticky-note text-yellow-600"></i>
                    Notes et Conditions
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea id="notes" name="notes" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="terms_conditions" class="block text-sm font-medium text-gray-700 mb-1">Conditions générales</label>
                        <textarea id="terms_conditions" name="terms_conditions" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('terms_conditions', $invoice->terms_conditions) }}</textarea>
                        @error('terms_conditions')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    <script>
        // Calcul automatique du total
        function calculateTotal() {
            const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
            const taxAmount = parseFloat(document.getElementById('tax_amount').value) || 0;
            const shippingAmount = parseFloat(document.getElementById('shipping_amount').value) || 0;
            const discountAmount = parseFloat(document.getElementById('discount_amount').value) || 0;
            
            const total = subtotal + taxAmount + shippingAmount - discountAmount;
            
            document.getElementById('total_amount_display').textContent = total.toLocaleString('fr-FR') + ' ' + document.getElementById('currency').value;
        }
        
        // Écouter les changements sur les champs de montant
        ['subtotal', 'tax_amount', 'shipping_amount', 'discount_amount', 'currency'].forEach(id => {
            document.getElementById(id).addEventListener('input', calculateTotal);
        });
        
        // Calculer le total au chargement
        calculateTotal();
    </script>
</x-layouts.admin>
