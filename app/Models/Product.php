<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'is_active',
    ];

    // Товар может быть в нескольких заказах
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
