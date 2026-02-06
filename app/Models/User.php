<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Заказы, которые обрабатывает менеджер
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Проверки ролей
    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isWarehouse()
    {
        return $this->role === 'warehouse';
    }

    public function isOrdersManager()
    {
        return $this->role === 'orders';
    }
}

