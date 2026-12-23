<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'reserved_quantity',
        'warehouse_location',
        'entry_date',
        'expiration_date',
        'batch_number',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'entry_date' => 'date',
        'expiration_date' => 'date',
    ];

    /**
     * Get the product this inventory belongs to
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get expiration alerts for this inventory
     */
    public function expirationAlerts(): HasMany
    {
        return $this->hasMany(ExpirationAlert::class);
    }

    /**
     * Check if inventory item is expired
     */
    public function isExpired(): bool
    {
        if (!$this->expiration_date) {
            return false;
        }
        return Carbon::parse($this->expiration_date)->isPast();
    }

    /**
     * Check if inventory item is expiring soon
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expiration_date) {
            return false;
        }
        
        $expirationDate = Carbon::parse($this->expiration_date);
        $thresholdDate = Carbon::now()->addDays($days);
        
        return $expirationDate->isBefore($thresholdDate) && !$expirationDate->isPast();
    }

    /**
     * Get days until expiration
     */
    public function daysUntilExpiration(): ?int
    {
        if (!$this->expiration_date) {
            return null;
        }
        
        return Carbon::now()->diffInDays($this->expiration_date, false);
    }

    /**
     * Get available quantity (total - reserved)
     */
    public function getAvailableQuantity(): int
    {
        return max(0, $this->quantity - $this->reserved_quantity);
    }

    /**
     * Scope to get active (non-expired) inventory
     */
    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expiration_date')
              ->orWhere('expiration_date', '>=', Carbon::today());
        });
    }

    /**
     * Scope to get expired inventory
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiration_date')
            ->where('expiration_date', '<', Carbon::today());
    }

    /**
     * Scope to get inventory expiring soon
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        $thresholdDate = Carbon::now()->addDays($days);
        
        return $query->whereNotNull('expiration_date')
            ->where('expiration_date', '>=', Carbon::today())
            ->where('expiration_date', '<=', $thresholdDate);
    }

    /**
     * Scope to filter by warehouse location
     */
    public function scopeLocation($query, $location)
    {
        if ($location) {
            return $query->where('warehouse_location', $location);
        }
        return $query;
    }
}
