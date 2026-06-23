<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModulePermission extends Model
{
    protected $fillable = [
        'user_id',
        'module_id',
        'can_view',
        'can_create',
        'can_update',
        'can_delete',
        'can_global',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'module_id' => 'integer',
            'can_view' => 'boolean',
            'can_create' => 'boolean',
            'can_update' => 'boolean',
            'can_delete' => 'boolean',
            'can_global' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
