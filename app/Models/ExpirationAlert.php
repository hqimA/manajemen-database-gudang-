<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpirationAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'expiration_date',
        'days_until_expiration',
        'is_notified',
        'notified_at',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'days_until_expiration' => 'integer',
        'is_notified' => 'boolean',
        'notified_at' => 'datetime',
    ];

    /**
     * Get the inventory this alert belongs to
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    /**
     * Scope to get unnotified alerts
     */
    public function scopeUnnotified($query)
    {
        return $query->where('is_notified', false);
    }

    /**
     * Scope to get alerts expiring within days
     */
    public function scopeExpiringWithin($query, int $days)
    {
        return $query->where('days_until_expiration', '<=', $days)
            ->where('days_until_expiration', '>=', 0);
    }
}
