<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'available',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'available' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->available && $this->stock > 0;
    }
}
