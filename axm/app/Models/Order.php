<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'procesando' => 'Procesando',
        'en_camino' => 'En camino',
        'entregado' => 'Entregado',
        'devuelto' => 'Devuelto',
    ];

    protected $fillable = [
        'user_id', 'customer_name', 'customer_email', 'address', 'city', 'zip',
        'delivery', 'payment', 'status', 'coupon_code',
        'subtotal', 'discount', 'shipping', 'total',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'discount' => 'float',
            'shipping' => 'float',
            'total' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(OrderLine::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
