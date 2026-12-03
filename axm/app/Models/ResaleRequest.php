<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResaleRequest extends Model
{
    protected $fillable = [
        'user_id', 'brand', 'model', 'size', 'condition', 'has_box',
        'has_accessories', 'authenticity_proof', 'demand', 'retail_price',
        'estimate_min', 'estimate_max', 'status', 'reason',
    ];

    protected function casts(): array
    {
        return [
            'has_box' => 'boolean',
            'has_accessories' => 'boolean',
            'authenticity_proof' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
