<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 25],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 60],
            ['name' => 'Eraser', 'price' => 0.75, 'stock' => 40],
            ['name' => 'Ruler', 'price' => 2.00, 'stock' => 15],
            ['name' => 'Backpack', 'price' => 29.99, 'stock' => 8],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
