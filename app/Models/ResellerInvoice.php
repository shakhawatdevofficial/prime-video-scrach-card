<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'invoice_number',
    'reseller_id',
    'coupon_quantity',
    'total_amount',
    'paid_amount',
    'credit_days',
    'due_date',
    'status',
    'paid_at',
])]
class ResellerInvoice extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the remaining due amount.
     */
    public function dueAmount(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }

    /**
     * Get the reseller who owns this invoice.
     */
    public function reseller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reseller_id');
    }

    /**
     * Get the coupons issued under this invoice.
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class, 'invoice_id');
    }

    /**
     * Determine whether the invoice is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'unpaid'
            && $this->due_date !== null
            && $this->due_date->isPast();
    }
}
