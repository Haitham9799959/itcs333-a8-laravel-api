<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop',
            'price' => 899.99,
            'stock' => 10
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 29.99,
            'stock' => 25
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 14.50,
            'stock' => 30
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 179.99,
            'stock' => 8
        ]);

        Item::create([
            'name' => 'Headphones',
            'price' => 49.99,
            'stock' => 15
        ]);
    }
}
