<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WarrantyRegistration extends Model
{
    protected $fillable = [
        'dealer_id',
        'warranty_id',
        'product_serial_number',
        'product_name',
        'model_number',
        'customer_name',
        'customer_mobile_number',
        'customer_email',
        'purchase_date',
        'warranty_start_date',
        'warranty_end_date',
        'invoice_path',
        'invoice_name',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'dealer_id' => 'integer',
            'purchase_date' => 'date',
            'warranty_start_date' => 'date',
            'warranty_end_date' => 'date',
        ];
    }

    public function dealer()
    {
        return $this->belongsTo(User::class, 'dealer_id');
    }

    public function getCustomerNameAttribute(?string $value): string
    {
        return Str::of($value ?? '')->squish()->title()->toString();
    }
}
