<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role of the user
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get transactions created by this user
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'created_by');
    }

    /**
     * Get approved transactions by this user
     */
    public function approvedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'approved_by');
    }

    /**
     * Get audit logs for this user
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === Role::ADMIN;
    }

    /**
     * Check if user is staff gudang
     */
    public function isStaffGudang(): bool
    {
        return $this->role && $this->role->name === Role::STAFF_GUDANG;
    }

    /**
     * Check if user is manager
     */
    public function isManager(): bool
    {
        return $this->role && $this->role->name === Role::MANAGER;
    }

    /**
     * Check if user is viewer
     */
    public function isViewer(): bool
    {
        return $this->role && $this->role->name === Role::VIEWER;
    }

    /**
     * Check if user is purchasing
     */
    public function isPurchasing(): bool
    {
        return $this->role && $this->role->name === Role::PURCHASING;
    }

    /**
     * Check if user has permission
     */
    public function hasPermission(string $permission): bool
    {
        if (!$this->role) {
            return false;
        }

        // Admin has all permissions
        if ($this->isAdmin()) {
            return true;
        }

        // Define permissions for each role
        $permissions = [
            Role::STAFF_GUDANG => [
                'view_dashboard',
                'create_transaction',
                'view_transaction',
                'view_report',
                'view_product',
                'view_supplier',
            ],
            Role::MANAGER => [
                'view_dashboard',
                'view_transaction',
                'approve_transaction',
                'reject_transaction',
                'view_report',
                'view_product',
                'view_supplier',
                'view_inventory',
            ],
            Role::VIEWER => [
                'view_dashboard',
                'view_transaction',
                'view_report',
                'view_product',
                'view_supplier',
                'view_inventory',
                'view_audit_log',
            ],
            Role::PURCHASING => [
                'view_dashboard',
                'create_inbound_transaction',
                'view_transaction',
                'view_report',
                'view_product',
                'create_supplier',
                'edit_supplier',
                'view_supplier',
            ],
        ];

        $rolePermissions = $permissions[$this->role->name] ?? [];
        return in_array($permission, $rolePermissions);
    }

    /**
     * Check if user can manage master data
     */
    public function canManageMasterData(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Check if user can delete records
     */
    public function canDelete(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Check if user can approve transactions
     */
    public function canApproveTransactions(): bool
    {
        return $this->isAdmin() || $this->isManager();
    }
}
