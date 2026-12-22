<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Seed the items table.
     */
    public function run(): void
    {
        $items = [
            ['name' => 'Wireless Mouse', 'price' => 24.99, 'stock' => 40],
            ['name' => 'Mechanical Keyboard', 'price' => 69.50, 'stock' => 25],
            ['name' => 'USB-C Hub', 'price' => 39.00, 'stock' => 30],
            ['name' => 'Webcam HD', 'price' => 49.99, 'stock' => 15],
            ['name' => 'Desk Lamp', 'price' => 29.75, 'stock' => 20],
            ['name' => 'Laptop Stand', 'price' => 34.50, 'stock' => 35],
        ];

        foreach ($items as $itemData) {
            Item::firstOrCreate(
                ['name' => $itemData['name']],
                $itemData
            );
        }
    }
}