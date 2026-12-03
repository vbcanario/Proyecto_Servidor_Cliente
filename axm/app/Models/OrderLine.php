<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderLine extends Model
{
    protected $fillable = [
        'order_id', 'variant_id', 'product_name', 'size', 'color',
        'quantity', 'unit_price', 'unit_cost',
    ];

    protected function casts(): array
    {
        return ['unit_price' => 'float', 'unit_cost' => 'float'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
