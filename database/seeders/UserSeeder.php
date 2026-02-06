<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Создаем Владельца
        User::updateOrCreate(
            ['email' => 'admin@shop.ru'],
            [
                'name' => 'Елизавета (Владелец)',
                'password' => Hash::make('password123'),
                'role' => 'owner'
            ]
        );
        
        // Создаем Менеджера склада
        User::updateOrCreate(
            ['email' => 'sklad@shop.ru'],
            ['name' => 'Иван Склад', 'password' => Hash::make('password123'), 'role' => 'warehouse_manager']
        );
    }
}
