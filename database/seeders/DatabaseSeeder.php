<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаем Владельца
        User::updateOrCreate(
            ['email' => 'admin@shop.ru'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ]
        );

        // 2. Создаем товары
        $products = [
            ['name' => 'Смартфон X', 'price' => 50000, 'description' => 'Флагман'],
            ['name' => 'Ноутбук Pro', 'price' => 120000, 'description' => 'Мощный'],
            ['name' => 'Наушники BT', 'price' => 5000, 'description' => 'Звук'],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => 10,
                    'is_visible' => true,
                ]
            );
        }
    }
}