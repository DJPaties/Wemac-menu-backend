<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'price',
        'discount_price',
        'is_discount',
        'cover_image',
        'category_id',
    ];

    protected $casts = [
        'is_discount' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}