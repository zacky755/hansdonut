<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Owner Hans Donuts',
            'email' => 'owner@hansdonut.test',
            'password' => Hash::make('password123'),
        ]);

        $reguler = Category::create([
            'name' => 'Donat Reguler & Medium',
            'description' => 'Donat dengan berbagai pilihan rasa dan topping',
        ]);

        $varian = [
            'Choconut', 'Choco Crunchy', 'Vanilla Oreo', 'Vanilla Red Velvet',
            'Green Tea', 'Tiramisu Choco', 'Green Tea Oreo', 'Strawberry',
            'Oreo', 'Choco Green Tea', 'Taro', 'Strawberry Coco',
        ];

        foreach ($varian as $nama) {
            Menu::create([
                'category_id' => $reguler->id,
                'name' => $nama,
                'price' => 0,   // GANTI dengan harga asli
                'stock' => 10,  // contoh, owner bisa edit lewat halaman admin
            ]);
        }
    }
}