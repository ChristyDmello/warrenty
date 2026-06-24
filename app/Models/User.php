<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'group_id',
    'username',
    'password',
    'title',
    'firstname',
    'middlename',
    'lastname',
    'gender',
    'date_of_birth',
    'email',
    'mobile',
    'telephone',
    'avatar',
    'avatar_path',
    'login_attempt',
    'last_login',
    'activation',
    'email_verified',
    'sms_verified',
    'remember_token',
    'is_active',
    'activated_by',
    'last_activity',
    'created_by',
    'updated_by',
    'device_token',
    'business_name',
    'business_code',
    'business_email',
    'business_mobile',
    'business_address',
    'city',
    'state',
    'postal_code',
    'gst_number',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'group_id' => 'integer',
            'is_active' => 'boolean',
            'email_verified' => 'boolean',
            'sms_verified' => 'boolean',
            'last_login' => 'datetime',
            'date_of_birth' => 'date',
            'activated_by' => 'integer',
            'last_activity' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    public function getNameAttribute(): string
    {
        $fullName = trim(implode(' ', array_filter([
            $this->firstname,
            $this->middlename,
            $this->lastname,
        ])));

        $displayName = $fullName !== '' ? $fullName : ($this->username ?? 'User');

        return Str::of($displayName)->squish()->title()->toString();
    }

    public function getGroupLabelAttribute(): string
    {
        return match ((int) $this->group_id) {
            1 => 'Admin',
            2 => 'Employee',
            3 => 'Dealer',
            default => 'Unknown',
        };
    }

    public function warranties()
    {
        return $this->hasMany(WarrantyRegistration::class, 'dealer_id');
    }

    public function modulePermissions()
    {
        return $this->hasMany(UserModulePermission::class);
    }

    public function permittedModules(): Collection
    {
        return Module::query()
            ->where('is_active', 1)
            ->whereHas('permissions', function ($query): void {
                $query->where('user_id', $this->id)
                    ->where('can_view', 1);
            })
            ->orderBy('sort_order')
            ->get();
    }

    public function hasModulePermission(string $moduleSlug, string $ability = 'view'): bool
    {
        $column = match ($ability) {
            'view' => 'can_view',
            'create' => 'can_create',
            'update' => 'can_update',
            'delete' => 'can_delete',
            'global' => 'can_global',
            default => null,
        };

        if (! $column) {
            return false;
        }

        return $this->modulePermissions()
            ->whereHas('module', fn ($query) => $query->where('slug', $moduleSlug)->where('is_active', 1))
            ->where($column, 1)
            ->exists();
    }
}
