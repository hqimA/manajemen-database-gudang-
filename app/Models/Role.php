<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // Role constants
    const ADMIN = 'Admin';
    const STAFF_GUDANG = 'Staff Gudang';
    const MANAGER = 'Manager/Supervisor';
    const VIEWER = 'Viewer/Auditor';
    const PURCHASING = 'Purchasing';

    /**
     * Get all users with this role
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if role is admin
     */
    public function isAdmin(): bool
    {
        return $this->name === self::ADMIN;
    }

    /**
     * Check if role is manager
     */
    public function isManager(): bool
    {
        return $this->name === self::MANAGER;
    }

    /**
     * Check if role is viewer
     */
    public function isViewer(): bool
    {
        return $this->name === self::VIEWER;
    }

    /**
     * Check if role is purchasing
     */
    public function isPurchasing(): bool
    {
        return $this->name === self::PURCHASING;
    }

    /**
     * Check if role is staff gudang
     */
    public function isStaffGudang(): bool
    {
        return $this->name === self::STAFF_GUDANG;
    }
}
