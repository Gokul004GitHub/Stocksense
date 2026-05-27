<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics',      'icon' => '💻', 'description' => 'Computers, phones, gadgets'],
            ['name' => 'Clothing',          'icon' => '👕', 'description' => 'Apparel and accessories'],
            ['name' => 'Food & Beverages',  'icon' => '☕', 'description' => 'Grocery and drinks'],
            ['name' => 'Furniture',         'icon' => '🪑', 'description' => 'Home and office furniture'],
            ['name' => 'Tools & Hardware',  'icon' => '🔧', 'description' => 'Hand tools and equipment'],
        ];

        $created = [];
        foreach ($categories as $cat) {
            $created[$cat['name']] = Category::create([
                'name'        => $cat['name'],
                'slug'        => Str::slug($cat['name']),
                'icon'        => $cat['icon'],
                'description' => $cat['description'],
            ]);
        }

        $products = [
            // Electronics
            ['name' => 'MacBook Pro M3 14"',     'sku' => 'APPLE-MBP14-M3',  'price' => 2499.00, 'cost' => 1800.00, 'stock' => 45,  'reorder' => 10, 'cat' => 'Electronics', 'sales' => 320],
            ['name' => 'Sony WH-1000XM5',         'sku' => 'SONY-WH-XM5',     'price' => 349.00,  'cost' => 220.00,  'stock' => 12,  'reorder' => 20, 'cat' => 'Electronics', 'sales' => 540],
            ['name' => 'Anker 7-in-1 USB-C Hub',  'sku' => 'ANK-UC7-HUB',     'price' => 59.00,   'cost' => 28.00,   'stock' => 0,   'reorder' => 15, 'cat' => 'Electronics', 'sales' => 210],
            ['name' => 'LG 27" 4K Monitor',       'sku' => 'LG-27UK850-B',    'price' => 599.00,  'cost' => 380.00,  'stock' => 18,  'reorder' => 8,  'cat' => 'Electronics', 'sales' => 180],
            ['name' => 'Keychron Q1 Keyboard',    'sku' => 'KEY-Q1-PRO',      'price' => 199.00,  'cost' => 110.00,  'stock' => 67,  'reorder' => 15, 'cat' => 'Electronics', 'sales' => 430],
            ['name' => 'Logitech MX Master 3',    'sku' => 'LOG-MX-M3',       'price' => 99.00,   'cost' => 55.00,   'stock' => 8,   'reorder' => 20, 'cat' => 'Electronics', 'sales' => 390],
            ['name' => 'iPhone 15 Pro 256GB',     'sku' => 'APL-IP15P-256',   'price' => 1199.00, 'cost' => 850.00,  'stock' => 22,  'reorder' => 10, 'cat' => 'Electronics', 'sales' => 660],
            ['name' => 'Samsung 65" QLED TV',     'sku' => 'SAM-65Q80C',      'price' => 1299.00, 'cost' => 820.00,  'stock' => 0,   'reorder' => 5,  'cat' => 'Electronics', 'sales' => 95],

            // Clothing
            ['name' => 'Nike Air Max 270',        'sku' => 'NIKE-AM270-BLK',  'price' => 150.00,  'cost' => 70.00,   'stock' => 120, 'reorder' => 30, 'cat' => 'Clothing',    'sales' => 820],
            ['name' => 'Levi\'s 501 Jeans',       'sku' => 'LEVI-501-32',     'price' => 79.00,   'cost' => 35.00,   'stock' => 5,   'reorder' => 25, 'cat' => 'Clothing',    'sales' => 450],
            ['name' => 'Adidas Classic Hoodie',   'sku' => 'ADI-HOOD-CLB',    'price' => 65.00,   'cost' => 28.00,   'stock' => 88,  'reorder' => 20, 'cat' => 'Clothing',    'sales' => 340],

            // Food & Beverages
            ['name' => 'Nespresso Pods 50pk',     'sku' => 'NES-POD-50',      'price' => 28.00,   'cost' => 14.00,   'stock' => 200, 'reorder' => 50, 'cat' => 'Food & Beverages', 'sales' => 1200],
            ['name' => 'Organic Green Tea 100pk', 'sku' => 'TEA-GRN-100',     'price' => 18.00,   'cost' => 8.00,    'stock' => 14,  'reorder' => 30, 'cat' => 'Food & Beverages', 'sales' => 380],

            // Furniture
            ['name' => 'ErgoStand Standing Desk', 'sku' => 'ERG-DESK-140',    'price' => 899.00,  'cost' => 450.00,  'stock' => 28,  'reorder' => 5,  'cat' => 'Furniture',   'sales' => 120],
            ['name' => 'Herman Miller Aeron',     'sku' => 'HM-AERON-B',      'price' => 1495.00, 'cost' => 900.00,  'stock' => 0,   'reorder' => 3,  'cat' => 'Furniture',   'sales' => 65],
            ['name' => 'IKEA KALLAX Shelf',       'sku' => 'IKE-KLLX-4X2',   'price' => 129.00,  'cost' => 55.00,   'stock' => 34,  'reorder' => 10, 'cat' => 'Furniture',   'sales' => 290],

            // Tools
            ['name' => 'DeWalt 20V Drill',        'sku' => 'DW-DCD777C2',     'price' => 179.00,  'cost' => 90.00,   'stock' => 42,  'reorder' => 10, 'cat' => 'Tools & Hardware', 'sales' => 210],
            ['name' => 'Stanley Tool Set 65pc',   'sku' => 'STA-STMT74101',   'price' => 89.00,   'cost' => 40.00,   'stock' => 7,   'reorder' => 15, 'cat' => 'Tools & Hardware', 'sales' => 175],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id'    => $created[$p['cat']]->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']) . '-' . Str::random(4),
                'sku'            => $p['sku'],
                'price'          => $p['price'],
                'cost_price'     => $p['cost'],
                'stock_quantity' => $p['stock'],
                'reorder_point'  => $p['reorder'],
                'sales_count'    => $p['sales'],
                'is_active'      => true,
                'description'    => "Quality {$p['name']} — available in our inventory.",
            ]);
        }

        $this->command->info('✅ Seeded ' . count($categories) . ' categories and ' . count($products) . ' products.');
    }
}
