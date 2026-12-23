<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'unit_of_measure',
        'price_per_unit',
        'min_stock',
        'description',
    ];

    protected $casts = [
        'price_per_unit' => 'decimal:2',
        'min_stock' => 'integer',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get all inventory records for this product
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get all transactions for this product
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get current total stock quantity
     */
    public function getCurrentStock(): int
    {
        return $this->inventories()
            ->sum('quantity');
    }

    /**
     * Get available stock (total - reserved)
     */
    public function getAvailableStock(): int
    {
        $total = $this->inventories()->sum('quantity');
        $reserved = $this->inventories()->sum('reserved_quantity');
        return $total - $reserved;
    }

    /**
     * Check if stock is below minimum threshold
     */
    public function isLowStock(): bool
    {
        return $this->getCurrentStock() <= $this->min_stock;
    }

    /**
     * Get total stock value
     */
    public function getStockValue(): float
    {
        return $this->getCurrentStock() * $this->price_per_unit;
    }

    /**
     * Scope to search products
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('category', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%");
    }

    /**
     * Scope to filter by category
     */
    public function scopeCategory($query, $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }
        return $query;
    }

    /**
     * Scope to get low stock products
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('(
            SELECT COALESCE(SUM(quantity), 0) 
            FROM inventories 
            WHERE inventories.product_id = products.id
        ) <= products.min_stock');
    }
}
