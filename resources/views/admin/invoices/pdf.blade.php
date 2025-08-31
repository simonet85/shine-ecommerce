<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            border-bottom: 2px solid #7a6b5f;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-info {
            float: left;
            width: 50%;
        }
        
        .receipt-info {
            float: right;
            width: 40%;
            text-align: right;
        }
        
        .clear {
            clear: both;
        }
        
        .company-title {
            font-size: 24px;
            font-weight: bold;
            color: #7a6b5f;
            margin-bottom: 10px;
        }
        
        .receipt-number {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #7a6b5f;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        
        .customer-info, .shipping-info {
            width: 48%;
            float: left;
        }
        
        .shipping-info {
            float: right;
        }
        
        .info-row {
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
            width: 80px;
            display: inline-block;
        }
        
        .info-value {
            color: #333;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .products-table th,
        .products-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        .products-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #7a6b5f;
        }
        
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .total-amount {
            font-size: 18px;
            color: #7a6b5f;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-paid { background-color: #d4edda; color: #155724; }
        .status-processing { background-color: #d1ecf1; color: #0c5460; }
        .status-shipped { background-color: #e2d9f3; color: #5a2d82; }
        .status-delivered { background-color: #d4edda; color: #155724; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
        .status-refunded { background-color: #e2e3e5; color: #383d41; }
        
        .tracking-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <div class="company-title">{{ $invoice->company_name }}</div>
            <div class="info-row">
                <span class="info-label">Adresse:</span>
                <span class="info-value">{{ $invoice->company_address }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Téléphone:</span>
                <span class="info-value">{{ $invoice->company_phone }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $invoice->company_email }}</span>
            </div>
            @if($invoice->company_website)
            <div class="info-row">
                <span class="info-label">Site web:</span>
                <span class="info-value">{{ $invoice->company_website }}</span>
            </div>
            @endif
        </div>
        
        <div class="receipt-info">
            <div class="receipt-number">REÇU #{{ $invoice->invoice_number }}</div>
            <div class="info-row">
                <span class="info-label">Date:</span>
                <span class="info-value">{{ $invoice->issue_date->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Heure:</span>
                <span class="info-value">{{ $invoice->issue_date->format('H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Statut:</span>
                <span class="status-badge status-{{ $invoice->status }}">
                    {{ $invoice->status_text }}
                </span>
            </div>
            @if($invoice->order)
            <div class="info-row">
                <span class="info-label">Commande:</span>
                <span class="info-value">#{{ $invoice->order->order_number }}</span>
            </div>
            @endif
            @if($invoice->payment_method)
            <div class="info-row">
                <span class="info-label">Paiement:</span>
                <span class="info-value">{{ $invoice->payment_method }}</span>
            </div>
            @endif
        </div>
        <div class="clear"></div>
    </div>

    <div class="section">
        <div class="section-title">Informations Client</div>
        <div class="customer-info">
            <div class="info-row">
                <span class="info-label">Nom:</span>
                <span class="info-value">{{ $invoice->customer_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $invoice->customer_email }}</span>
            </div>
            @if($invoice->customer_phone)
            <div class="info-row">
                <span class="info-label">Téléphone:</span>
                <span class="info-value">{{ $invoice->customer_phone }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">Adresse:</span>
                <span class="info-value">
                    {{ $invoice->customer_address }}<br>
                    {{ $invoice->customer_city }}, {{ $invoice->customer_postal_code }}<br>
                    {{ $invoice->customer_country }}
                </span>
            </div>
        </div>
        
        @if($invoice->shipping_address)
        <div class="shipping-info">
            <div class="section-title">Adresse de Livraison</div>
            <div class="info-row">
                <span class="info-label">Adresse:</span>
                <span class="info-value">
                    {{ $invoice->shipping_address }}<br>
                    {{ $invoice->shipping_city }}, {{ $invoice->shipping_postal_code }}<br>
                    {{ $invoice->shipping_country }}
                </span>
            </div>
            @if($invoice->shipping_method)
            <div class="info-row">
                <span class="info-label">Méthode:</span>
                <span class="info-value">{{ $invoice->shipping_method }}</span>
            </div>
            @endif
        </div>
        @endif
        <div class="clear"></div>
    </div>

    @if($invoice->order && $invoice->order->items->count() > 0)
    <div class="section">
        <div class="section-title">Produits Commandés</div>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format(($item->unit_price ?? $item->price ?? 0), 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
                    <td>{{ number_format(($item->total_price ?? $item->total ?? 0), 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Récapitulatif des Montants</div>
        <table class="products-table">
            <tr>
                <td><strong>Sous-total</strong></td>
                <td>{{ number_format($invoice->subtotal, 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
            </tr>
            @if($invoice->tax_amount > 0)
            <tr>
                <td><strong>Taxes</strong></td>
                <td>{{ number_format($invoice->tax_amount, 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
            </tr>
            @endif
            @if($invoice->shipping_amount > 0)
            <tr>
                <td><strong>Livraison</strong></td>
                <td>{{ number_format($invoice->shipping_amount, 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
            </tr>
            @endif
            @if($invoice->discount_amount > 0)
            <tr>
                <td><strong>Remise</strong></td>
                <td>-{{ number_format($invoice->discount_amount, 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td><strong>Total</strong></td>
                <td class="total-amount">{{ number_format($invoice->total_amount, 0, ',', ' ') }} {{ $invoice->currency === 'XOF' ? 'FCFA' : $invoice->currency }}</td>
            </tr>
        </table>
    </div>

    @if($invoice->tracking_number)
    <div class="section">
        <div class="section-title">Informations de Suivi</div>
        <div class="tracking-info">
            <div class="info-row">
                <span class="info-label">Transporteur:</span>
                <span class="info-value">{{ ucfirst($invoice->carrier) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Numéro de suivi:</span>
                <span class="info-value">{{ $invoice->tracking_number }}</span>
            </div>
            @if($invoice->tracking_url)
            <div class="info-row">
                <span class="info-label">Suivi en ligne:</span>
                <span class="info-value">{{ $invoice->tracking_url }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if($invoice->order && $invoice->order->courier)
    <div class="section">
        <div class="section-title">Livreur Assigné</div>
        <table style="width:100%; border-collapse:collapse;">
            <tr>
                <td style="padding:6px 0;"><strong>Nom:</strong></td>
                <td style="padding:6px 0;">{{ $invoice->order->courier->name }}</td>
            </tr>
            @if($invoice->order->courier->phone)
            <tr>
                <td style="padding:6px 0;"><strong>Téléphone:</strong></td>
                <td style="padding:6px 0;">{{ $invoice->order->courier->phone }}</td>
            </tr>
            @endif
            @if($invoice->order->courier->email)
            <tr>
                <td style="padding:6px 0;"><strong>Email:</strong></td>
                <td style="padding:6px 0;">{{ $invoice->order->courier->email }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    @if($invoice->notes || $invoice->terms_conditions)
    <div class="section">
        <div class="section-title">Notes et Conditions</div>
        @if($invoice->notes)
        <div style="margin-bottom: 15px;">
            <strong>Notes:</strong><br>
            {{ $invoice->notes }}
        </div>
        @endif
        @if($invoice->terms_conditions)
        <div>
            <strong>Conditions générales:</strong><br>
            {{ $invoice->terms_conditions }}
        </div>
        @endif
    </div>
    @endif

    <div class="footer">
        <p><strong>{{ $invoice->company_name }}</strong> - {{ $invoice->company_address }}</p>
        <p>Téléphone: {{ $invoice->company_phone }} | Email: {{ $invoice->company_email }}</p>
        @if($invoice->company_website)
        <p>Site web: {{ $invoice->company_website }}</p>
        @endif
        <p style="margin-top: 10px; font-size: 9px; color: #999;">
            Reçu généré le {{ now()->format('d/m/Y à H:i') }} | 
            Numéro de reçu: {{ $invoice->invoice_number }}
        </p>
    </div>
</body>
</html>
