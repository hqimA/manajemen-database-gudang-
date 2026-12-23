<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_date',
        'transaction_type',
        'status',
        'product_id',
        'supplier_id',
        'quantity',
        'unit_price',
        'total_price',
        'destination',
        'notes',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Transaction types
    const TYPE_INBOUND = 'inbound';
    const TYPE_OUTBOUND = 'outbound';
    const TYPE_ADJUSTMENT = 'adjustment';

    // Transaction statuses
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * Get the product this transaction belongs to
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the supplier this transaction belongs to
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the user who created this transaction
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this transaction
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if transaction is inbound
     */
    public function isInbound(): bool
    {
        return $this->transaction_type === self::TYPE_INBOUND;
    }

    /**
     * Check if transaction is outbound
     */
    public function isOutbound(): bool
    {
        return $this->transaction_type === self::TYPE_OUTBOUND;
    }

    /**
     * Check if transaction is adjustment
     */
    public function isAdjustment(): bool
    {
        return $this->transaction_type === self::TYPE_ADJUSTMENT;
    }

    /**
     * Check if transaction is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if transaction is approved
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if transaction is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Scope to filter inbound transactions
     */
    public function scopeInbound($query)
    {
        return $query->where('transaction_type', self::TYPE_INBOUND);
    }

    /**
     * Scope to filter outbound transactions
     */
    public function scopeOutbound($query)
    {
        return $query->where('transaction_type', self::TYPE_OUTBOUND);
    }

    /**
     * Scope to filter adjustment transactions
     */
    public function scopeAdjustment($query)
    {
        return $query->where('transaction_type', self::TYPE_ADJUSTMENT);
    }

    /**
     * Scope to filter by date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('transaction_date', [$startDate, $endDate]);
        }
        return $query;
    }

    /**
     * Scope to filter by status
     */
    public function scopeStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope to get approved transactions
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope to get pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }
}
