<x-layouts.admin>
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Reçu #{{ $invoice->invoice_number }}</h2>
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $invoice->status_badge }}">
                        {{ $invoice->status_text }}
                    </span>
                </div>

                <!-- Informations de base -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations du Reçu</h3>
                        <div class="space-y-2">
                            <div><strong>Numéro:</strong> {{ $invoice->invoice_number }}</div>
                            <div><strong>Date:</strong> {{ $invoice->issue_date->format('d/m/Y H:i') }}</div>
                            <div><strong>Statut:</strong> {{ $invoice->status_text }}</div>
                            @if($invoice->order)
                            <div><strong>Commande:</strong> #{{ $invoice->order->order_number }}</div>
                            @endif
                            @if($invoice->payment_method)
                            <div><strong>Méthode de paiement:</strong> {{ $invoice->payment_method }}</div>
                            @endif
                            @if($invoice->payment_reference)
                            <div><strong>Référence:</strong> {{ $invoice->payment_reference }}</div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations Client</h3>
                        <div class="space-y-2">
                            <div><strong>Nom:</strong> {{ $invoice->customer_name }}</div>
                            <div><strong>Email:</strong> {{ $invoice->customer_email }}</div>
                            @if($invoice->customer_phone)
                            <div><strong>Téléphone:</strong> {{ $invoice->customer_phone }}</div>
                            @endif
                            <div><strong>Adresse:</strong><br>
                                {{ $invoice->customer_address }}<br>
                                {{ $invoice->customer_city }}, {{ $invoice->customer_postal_code }}<br>
                                {{ $invoice->customer_country }}
                            </div>
                        </div>
                    </div>
                </div>

                @if($invoice->shipping_address)
                <!-- Adresse de livraison -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Adresse de Livraison</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-2">
                            <div>{{ $invoice->shipping_address }}</div>
                            <div>{{ $invoice->shipping_city }}, {{ $invoice->shipping_postal_code }}</div>
                            <div>{{ $invoice->shipping_country }}</div>
                            @if($invoice->shipping_method)
                            <div><strong>Méthode de livraison:</strong> {{ $invoice->shipping_method }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if($invoice->tracking_number)
                <!-- Informations de suivi -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations de Suivi</h3>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="space-y-2">
                            <div><strong>Transporteur:</strong> {{ ucfirst($invoice->carrier) }}</div>
                            <div><strong>Numéro de suivi:</strong> {{ $invoice->tracking_number }}</div>
                            @if($invoice->tracking_url)
                            <div><strong>Suivi en ligne:</strong> 
                                <a href="{{ $invoice->tracking_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    Suivre le colis
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if($invoice->order && $invoice->order->courier)
                <!-- Livreur Assigné -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Livreur Assigné</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-1">
                            <div><strong>Nom:</strong> {{ $invoice->order->courier->name }}</div>
                            @if($invoice->order->courier->phone)
                            <div><strong>Téléphone:</strong> {{ $invoice->order->courier->phone }}</div>
                            @endif
                            @if($invoice->order->courier->email)
                            <div><strong>Email:</strong> {{ $invoice->order->courier->email }}</div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if($invoice->order && $invoice->order->items->count() > 0)
                <!-- Produits commandés -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Produits Commandés</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($invoice->order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->product->name ?? 'Produit supprimé' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format(($item->unit_price ?? $item->price ?? 0), 0, ',', ' ') }} {{ $invoice->display_currency }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format(($item->total_price ?? $item->total ?? 0), 0, ',', ' ') }} {{ $invoice->display_currency }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Récapitulatif des montants -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Récapitulatif des Montants</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span>Sous-total:</span>
                                <span>{{ number_format($invoice->subtotal, 0, ',', ' ') }} {{ $invoice->display_currency }}</span>
                            </div>
                            @if($invoice->tax_amount > 0)
                            <div class="flex justify-between">
                                <span>Taxes:</span>
                                <span>{{ number_format($invoice->tax_amount, 0, ',', ' ') }} {{ $invoice->display_currency }}</span>
                            </div>
                            @endif
                            @if($invoice->shipping_amount > 0)
                            <div class="flex justify-between">
                                <span>Livraison:</span>
                                <span>{{ number_format($invoice->shipping_amount, 0, ',', ' ') }} {{ $invoice->display_currency }}</span>
                            </div>
                            @endif
                            @if($invoice->discount_amount > 0)
                            <div class="flex justify-between">
                                <span>Remise:</span>
                                <span>-{{ number_format($invoice->discount_amount, 0, ',', ' ') }} {{ $invoice->display_currency }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between font-bold text-lg border-t pt-2">
                                <span>Total:</span>
                                <span>{{ number_format($invoice->total_amount, 0, ',', ' ') }} {{ $invoice->display_currency }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($invoice->notes || $invoice->terms_conditions)
                <!-- Notes et conditions -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Notes et Conditions</h3>
                    <div class="space-y-4">
                        @if($invoice->notes)
                        <div>
                            <strong>Notes:</strong>
                            <p class="mt-1 text-gray-600">{{ $invoice->notes }}</p>
                        </div>
                        @endif
                        @if($invoice->terms_conditions)
                        <div>
                            <strong>Conditions générales:</strong>
                            <p class="mt-1 text-gray-600">{{ $invoice->terms_conditions }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex justify-between items-center pt-6 border-t">
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.invoices.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Retour à la liste
                        </a>
                        <a href="{{ route('admin.invoices.download', $invoice) }}" 
                           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Télécharger PDF
                        </a>
                    </div>

                    @if(auth()->user()->hasRole('admin'))
                    <div class="flex flex-wrap gap-2 items-center">
                        <a href="{{ route('admin.invoices.edit', $invoice) }}" 
                           class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Modifier
                        </a>
                        
                        <form method="POST" action="{{ route('admin.invoices.mark-as-paid', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Payé</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-as-processing', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">En traitement</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-as-shipped', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Expédié</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-as-delivered', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Livré</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-as-cancelled', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Annulé</button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-as-refunded', $invoice) }}">
                            @csrf
                            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Remboursé</button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
