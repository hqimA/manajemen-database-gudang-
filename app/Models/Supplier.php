<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'contact_info',
        'address',
        'phone',
        'email',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * Get all transactions related to this supplier
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get active transactions for this supplier
     */
    public function activeTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class)
            ->where('status', 'approved');
    }

    /**
     * Scope to search suppliers by name
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('contact_info', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%");
    }
}
