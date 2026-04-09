<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'min_qty',
        'stock',
        'infinite_stock',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'infinite_stock' => 'boolean',
            'active'         => 'boolean',
            'price'          => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function firstImage()
    {
        return $this->hasOne(ProductImage::class)->orderBy('order');
    }
}