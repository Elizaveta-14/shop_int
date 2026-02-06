<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'total_price',
        'status',
    ];

    // Менеджер, который обрабатывает заказ
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Позиции в заказе
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
