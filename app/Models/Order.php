<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'items',
        'total',
        'status',
        'confirmation_status',
        'payment_method',
        'customer_name',
        'customer_email',
        'phone',
        'address',
        'confirmed_at',
        'shipped_at',
        'is_shipped',
    ];

    protected $casts = [
        'items' => 'array',
        'total' => 'float',
        
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_shipped' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->order_number)) {
                // try generate a unique 6-digit numeric code
                $tries = 0;
                do {
                    $code = random_int(100000, 999999);
                    $exists = self::where('order_number', (string) $code)->exists();
                    $tries++;
                } while ($exists && $tries < 20);

                // fallback: if still exists, append timestamp substring
                if ($exists) {
                    $code = substr((string) time(), -6);
                }

                $model->order_number = (string) $code;
            }
        });
    }
}
