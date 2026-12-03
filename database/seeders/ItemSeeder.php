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
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic 2.4GHz optical mouse',
                'price' => 24.99,
                'quantity' => 40,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'Compact tenkeyless tactile keyboard',
                'price' => 69.50,
                'quantity' => 25,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 multiport adapter with HDMI and PD',
                'price' => 39.00,
                'quantity' => 30,
            ],
            [
                'name' => 'Webcam HD',
                'description' => '1080p desktop camera with built-in microphone',
                'price' => 49.99,
                'quantity' => 15,
            ],
            [
                'name' => 'Desk Lamp',
                'description' => 'Adjustable LED task lamp with dimmer',
                'price' => 29.75,
                'quantity' => 20,
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Aluminum riser for notebooks up to 17 inches',
                'price' => 34.50,
                'quantity' => 35,
            ],
        ];

        foreach ($items as $itemData) {
            Item::firstOrCreate(
                ['name' => $itemData['name']],
                $itemData
            );
        }
    }
}