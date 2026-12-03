<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'percent', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
