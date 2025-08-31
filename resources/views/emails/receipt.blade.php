<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de commande #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
        }
        
        .container {
            max-width: 650px;
            margin: 20px auto;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #7a6b5f, #8a7a6d);
            color: white;
            padding: 40px 30px;
            text-align: left;
            position: relative;
        }
        
        .header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }
        
        .receipt-title {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: 300;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .receipt-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 20px;
        }
        
        .receipt-number {
            font-size: 14px;
            font-weight: 600;
        }
        
        .receipt-date {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px 30px;
        }
        
        .billing-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 40px;
        }
        
        .billing-info {
            flex: 1;
        }
        
        .section-title {
            font-size: 12px;
            color: #7a6b5f;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #7a6b5f;
        }
        
        .info-line {
            margin-bottom: 8px;
            font-size: 14px;
            color: #2c3e50;
        }
        
        .info-line strong {
            color: #7a6b5f;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .items-table thead {
            background: #f8f9fa;
        }
        
        .items-table th {
            padding: 18px 15px;
            text-align: left;
            font-size: 12px;
            color: #7a6b5f;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .items-table th:last-child {
            text-align: right;
        }
        
        .items-table td {
            padding: 20px 15px;
            border-bottom: 1px solid #f1f3f4;
            font-size: 14px;
        }
        
        .items-table td:last-child {
            text-align: right;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .item-name {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 4px;
        }
        
        .item-details {
            font-size: 12px;
            color: #6c757d;
        }
        
        .totals-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-top: 30px;
        }
        
        .total-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            font-size: 14px;
        }
        
        .total-line.final {
            border-top: 2px solid #7a6b5f;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: #7a6b5f;
        }
        
        .signature-section {
            text-align: center;
            margin: 40px 0 20px;
            padding: 20px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-radius: 8px;
        }
        
        .signature-line {
            width: 200px;
            height: 2px;
            background: #7a6b5f;
            margin: 20px auto 10px;
        }
        
        .signature-text {
            font-size: 14px;
            color: #6c757d;
            font-style: italic;
        }
        
        .footer {
            background: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .thank-you {
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 15px;
            color: #ecf0f1;
        }
        
        .terms {
            background: #34495e;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        
        .terms-title {
            font-size: 12px;
            color: #e74c3c;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        
        .terms-content {
            font-size: 12px;
            line-height: 1.5;
            color: #bdc3c7;
        }
        
        .company-info {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 15px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            
            .billing-section {
                flex-direction: column;
                gap: 20px;
            }
            
            .header, .content {
                padding: 20px;
            }
            
            .items-table th,
            .items-table td {
                padding: 12px 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">Arvea</div>
            <div class="receipt-title">Reçu</div>
            <div class="receipt-info">
                <div>
                    <div class="receipt-number">REÇU #{{ $order->order_number }}</div>
                    <div class="receipt-date">{{ $order->created_at->format('d/m/Y') }}</div>
                </div>
                <div style="text-align: right;">
                    <div class="receipt-date">{{ $order->created_at->format('H:i') }}</div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Billing Information -->
            <div class="billing-section">
                <div class="billing-info">
                    <div class="section-title">Facturer À</div>
                    <div class="info-line"><strong>{{ $user->name }}</strong></div>
                    <div class="info-line">{{ $user->email }}</div>
                    @if($order->shipping_address)
                        <div class="info-line">{{ $order->shipping_address }}</div>
                    @endif
                    <div class="info-line">Abidjan, Côte d'Ivoire</div>
                </div>
                
                <div class="billing-info">
                    <div class="section-title">Informations Commande</div>
                    <div class="info-line">
                        <strong>Statut:</strong> 
                        <span class="status-badge {{ $order->payment_status === 'paid' ? 'status-paid' : 'status-pending' }}">
                            {{ $order->payment_status === 'paid' ? 'Payé' : 'En cours' }}
                        </span>
                    </div>
                    <div class="info-line"><strong>Méthode de paiement:</strong> 
                        @if($order->payment_method === 'card')
                            Carte bancaire
                        @elseif($order->payment_method === 'paypal')
                            PayPal
                        @elseif($order->payment_method === 'cash')
                            Espèces à la livraison
                        @else
                            Non spécifié
                        @endif
                    </div>
                    <div class="info-line"><strong>Date:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Qté</th>
                        <th>Description</th>
                        <th>Prix Unitaire</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderItems as $item)
                    <tr>
                        <td>{{ $item->quantity }}</td>
                        <td>
                            <div class="item-name">{{ $item->product->name }}</div>
                            <div class="item-details">Article #{{ $item->product->id }}</div>
                        </td>
                        <td>{{ number_format($item->price, 0, ',', ' ') }} XOF</td>
                        <td>{{ number_format($item->total, 0, ',', ' ') }} XOF</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div class="totals-section">
                <div class="total-line">
                    <span>Sous-total</span>
                    <span>{{ number_format($order->total_amount, 0, ',', ' ') }} XOF</span>
                </div>
                <div class="total-line">
                    <span>TVA (0%)</span>
                    <span>0 XOF</span>
                </div>
                <div class="total-line">
                    <span>Frais de livraison</span>
                    <span>0 XOF</span>
                </div>
                <div class="total-line final">
                    <span>TOTAL</span>
                    <span>{{ number_format($order->total_amount, 0, ',', ' ') }} XOF</span>
                </div>
            </div>

            <!-- Signature Section -->
            <div class="signature-section">
                <div class="signature-line"></div>
                <div class="signature-text">Signature autorisée</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Merci pour votre confiance</div>
            
            <div class="terms">
                <div class="terms-title">Conditions & Modalités</div>
                <div class="terms-content">
                    Le paiement est dû dans les 15 jours suivant la réception de cette facture. 
                    Merci de votre confiance et de votre fidélité à Arvea.
                </div>
            </div>
            
            <div class="company-info">
                <strong>Arvea</strong><br>
                Abidjan, Côte d'Ivoire<br>
                Tél : +225 27 22 49 56 78 | Courriel : contact@arvea.ci<br>
                www.arvea.ci
            </div>
        </div>
    </div>
</body>
</html>