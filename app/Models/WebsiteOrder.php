<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'advance_paid' => 'boolean',
        'advance_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'advance_paid_at' => 'datetime',
        'note_updated_at' => 'datetime',
    ];

    /**
     * Parse advance payment info from note if schema columns have not been migrated yet.
     */
    public function getResolvedAdvanceAmountAttribute(): float
    {
        if (isset($this->attributes['advance_amount']) && (float) $this->attributes['advance_amount'] > 0) {
            return (float) $this->attributes['advance_amount'];
        }
        if (!empty($this->note) && preg_match('/Advance Delivery:\s*PAID\s*৳?\s*([0-9]+(?:\.[0-9]+)?)/i', $this->note, $m)) {
            return (float) $m[1];
        }
        return 0.0;
    }

    public function getIsAdvancePaidAttribute(): bool
    {
        if (!empty($this->attributes['advance_paid'])) {
            return (bool) $this->attributes['advance_paid'];
        }
        return $this->resolved_advance_amount > 0 || str_contains(strtolower((string) ($this->payment_method ?? '')), 'advance');
    }

    public function items()
    {
        return $this->hasMany(WebsiteOrderItem::class, 'website_order_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
