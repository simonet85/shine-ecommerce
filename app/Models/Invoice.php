<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'status',
        'issue_date',
        'paid_at',
        'cancelled_at',
        'shipped_at',
        'delivered_at',
        'refunded_at',
        'order_id',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_postal_code',
        'customer_country',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_country',
        'shipping_method',
        'tracking_number',
        'carrier',
        'company_name',
        'company_address',
        'company_phone',
        'company_email',
        'company_website',
        'company_tax_number',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'total_amount',
        'currency',
        'payment_method',
        'payment_reference',
        'transaction_id',
        'notes',
        'terms_conditions',
        'pdf_path',
    ];

    protected $casts = [
        'issue_date' => 'datetime',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'refunded_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // Statuts pour reçu de commande e-commerce
    const STATUS_PENDING = 'pending';      // En attente de paiement
    const STATUS_PAID = 'paid';            // Payée
    const STATUS_PROCESSING = 'processing'; // En cours de traitement
    const STATUS_SHIPPED = 'shipped';      // Expédiée
    const STATUS_DELIVERED = 'delivered';   // Livrée
    const STATUS_CANCELLED = 'cancelled';   // Annulée
    const STATUS_REFUNDED = 'refunded';     // Remboursée

    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_PAID => 'Payée',
            self::STATUS_PROCESSING => 'En traitement',
            self::STATUS_SHIPPED => 'Expédiée',
            self::STATUS_DELIVERED => 'Livrée',
            self::STATUS_CANCELLED => 'Annulée',
            self::STATUS_REFUNDED => 'Remboursée',
        ];
    }

    /**
     * Relations
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    public function scopeShipped($query)
    {
        return $query->where('status', self::STATUS_SHIPPED);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', self::STATUS_DELIVERED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeRefunded($query)
    {
        return $query->where('status', self::STATUS_REFUNDED);
    }

    /**
     * Accesseurs
     */
    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            self::STATUS_PENDING => 'bg-yellow-100 text-yellow-800',
            self::STATUS_PAID => 'bg-green-100 text-green-800',
            self::STATUS_PROCESSING => 'bg-blue-100 text-blue-800',
            self::STATUS_SHIPPED => 'bg-purple-100 text-purple-800',
            self::STATUS_DELIVERED => 'bg-green-100 text-green-800',
            self::STATUS_CANCELLED => 'bg-red-100 text-red-800',
            self::STATUS_REFUNDED => 'bg-gray-100 text-gray-800',
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getStatusTextAttribute(): string
    {
        return self::getStatuses()[$this->status] ?? 'Inconnu';
    }

    public function getIsOverdueAttribute(): bool
    {
        // Pour un reçu, pas d'échéance de paiement
        return false;
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function getFormattedTotalAttribute(): string
    {
        $display = $this->currency === 'XOF' ? 'FCFA' : $this->currency;
        return number_format($this->total_amount, 0, ',', ' ') . ' ' . $display;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        $display = $this->currency === 'XOF' ? 'FCFA' : $this->currency;
        return number_format($this->subtotal, 0, ',', ' ') . ' ' . $display;
    }

    public function getDisplayCurrencyAttribute(): string
    {
        return $this->currency === 'XOF' ? 'FCFA' : (string) $this->currency;
    }

    public function getCanBeCancelledAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PAID]);
    }

    public function getCanBeRefundedAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_PROCESSING, self::STATUS_SHIPPED, self::STATUS_DELIVERED]);
    }

    public function getShippingAddressFormattedAttribute(): string
    {
        if (!$this->shipping_address) {
            return $this->customer_address;
        }

        return $this->shipping_address . "\n" . 
               $this->shipping_city . ", " . $this->shipping_postal_code . "\n" . 
               $this->shipping_country;
    }

    public function getTrackingUrlAttribute(): ?string
    {
        if (!$this->tracking_number || !$this->carrier) {
            return null;
        }

        // URLs de suivi pour différents transporteurs
        $carrierUrls = [
            'fedex' => "https://www.fedex.com/fedextrack/?trknbr={$this->tracking_number}",
            'ups' => "https://www.ups.com/track?tracknum={$this->tracking_number}",
            'dhl' => "https://www.dhl.com/fr-fr/home/tracking/tracking-express.html?submit=1&tracking-id={$this->tracking_number}",
            'colissimo' => "https://www.laposte.fr/outils/suivre-vos-envois?code={$this->tracking_number}",
        ];

        return $carrierUrls[strtolower($this->carrier)] ?? null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        if ($this->pdf_path) {
            return asset('storage/' . $this->pdf_path);
        }
        
        return null;
    }

    /**
     * Méthodes pour les reçus de commande
     */
    public function markAsPaid(): void
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
        ]);
    }

    public function markAsProcessing(): void
    {
        $this->update([
            'status' => self::STATUS_PROCESSING,
        ]);
    }

    public function markAsShipped(string $trackingNumber = null, string $carrier = null): void
    {
        $this->update([
            'status' => self::STATUS_SHIPPED,
            'shipped_at' => now(),
            'tracking_number' => $trackingNumber,
            'carrier' => $carrier,
        ]);
    }

    public function markAsDelivered(): void
    {
        $this->update([
            'status' => self::STATUS_DELIVERED,
            'delivered_at' => now(),
        ]);
    }

    public function markAsCancelled(): void
    {
        $this->update([
            'status' => self::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);
    }

    public function markAsRefunded(): void
    {
        $this->update([
            'status' => self::STATUS_REFUNDED,
            'refunded_at' => now(),
        ]);
    }

    public function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        
        $lastInvoice = static::where('invoice_number', 'like', "RECU-{$year}{$month}-%")
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "RECU-{$year}{$month}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Boot method pour générer automatiquement le numéro de facture
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = $invoice->generateInvoiceNumber();
            }
        });
    }
}
