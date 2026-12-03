<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const CATEGORIES = [
        'urbanas' => 'Urbanas',
        'deportivas' => 'Deportivas',
        'edicion-limitada' => 'Edición limitada',
    ];

    protected $fillable = [
        'brand_id', 'name', 'category', 'description', 'price', 'cost',
        'accent', 'featured', 'active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'cost' => 'float',
            'featured' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(Variant::class);
    }

    public function totalStock(): int
    {
        return (int) $this->variants->sum('stock');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
