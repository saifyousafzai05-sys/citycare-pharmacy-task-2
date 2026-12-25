<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Pain Relief' => [
                ['Paracetamol 500mg', 3.50, 120],
                ['Ibuprofen 200mg', 5.25, 90],
                ['Aspirin 75mg', 4.00, 80],
                ['Diclofenac Gel 30g', 8.75, 45],
                ['Heat Relief Balm', 6.50, 55],
                ['Muscle Pain Spray', 9.25, 35],
                ['Paracetamol Suspension', 4.75, 60],
                ['Pain Relief Patch', 7.50, 40],
            ],
            'Cold & Flu' => [
                ['Cough Syrup 100ml', 6.25, 70],
                ['Throat Lozenges', 3.00, 150],
                ['Saline Nasal Spray', 5.50, 65],
                ['Vitamin C 500mg', 7.00, 100],
                ['Digital Thermometer', 12.50, 30],
                ['Steam Inhalation Balm', 5.75, 50],
                ['Menthol Chest Rub', 6.00, 45],
                ['Disposable Face Masks (10)', 4.50, 200],
            ],
            'Vitamins & Supplements' => [
                ['Multivitamin Tablets', 12.00, 75],
                ['Vitamin D3 1000 IU', 8.50, 90],
                ['Vitamin B-Complex', 9.00, 70],
                ['Calcium Tablets', 10.50, 60],
                ['Zinc 20mg', 6.75, 85],
                ['Iron Tablets', 7.25, 55],
                ['Vitamin E Capsules', 11.00, 40],
                ['Electrolyte Sachets', 2.50, 160],
            ],
            'First Aid' => [
                ['Adhesive Bandages (20)', 3.25, 180],
                ['Sterile Gauze Pads', 4.50, 100],
                ['Antiseptic Solution 100ml', 5.75, 65],
                ['Medical Adhesive Tape', 2.75, 90],
                ['Digital First Aid Kit', 18.00, 25],
                ['Disposable Gloves (10)', 4.00, 120],
                ['Wound Dressing Pack', 6.50, 55],
                ['Cotton Wool 100g', 3.50, 80],
            ],
            'Personal Care' => [
                ['Hand Sanitizer 100ml', 3.75, 130],
                ['Gentle Skin Moisturizer', 8.00, 50],
                ['SPF 30 Sunscreen', 14.50, 35],
                ['Antibacterial Hand Wash', 5.00, 70],
                ['Soft Toothbrush', 2.25, 100],
                ['Sensitive Toothpaste', 4.25, 85],
                ['Baby Wipes ( pack of  over 40)', 5.50, 65],
                ['Reusable Hot Water Bottle', 10.00, 30],
            ],
        ];

        $categoryIds = [];
        foreach ($catalogue as $categoryName => $products) {
            $categoryIds[$categoryName] = DB::table('categories')->insertGetId([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'description' => 'Generated sample products for ' . $categoryName . '.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($products as [$name, $price, $stock]) {
                DB::table('products')->insert([
                    'category_id' => $categoryIds[$categoryName],
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => 'Sample over-the-counter pharmacy catalogue item.',
                    'price' => $price,
                    'stock' => $stock,
                    'image' => 'https://placehold.co/600x600?text=' . urlencode($name),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $sampleOrders = [
            [
                'customer_name' => 'Ayesha Khan',
                'customer_email' => 'ayesha@example.test',
                'customer_phone' => '0300-0000001',
                'status' => 'pending',
                'items' => [['Paracetamol 500mg', 2], ['Vitamin C 500mg', 1]],
            ],
            [
                'customer_name' => 'Hamza Ali',
                'customer_email' => 'hamza@example.test',
                'customer_phone' => '0300-0000002',
                'status' => 'confirmed',
                'items' => [['Cough Syrup 100ml', 1], ['Throat Lozenges', 2]],
            ],
            [
                'customer_name' => 'Sara Ahmed',
                'customer_email' => 'sara@example.test',
                'customer_phone' => '0300-0000003',
                'status' => 'ready_for_pickup',
                'items' => [['Adhesive Bandages (20)', 1], ['Hand Sanitizer 100ml', 2]],
            ],
        ];

        foreach ($sampleOrders as $index => $sample) {
            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'CC-' . now()->format('Ymd') . '-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'customer_name' => $sample['customer_name'],
                'customer_email' => $sample['customer_email'],
                'customer_phone' => $sample['customer_phone'],
                'pickup_method' => 'store_pickup',
                'status' => $sample['status'],
                'subtotal' => 0,
                'total' => 0,
                'notes' => 'Generated demonstration order. No real patient data.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $subtotal = 0;
            foreach ($sample['items'] as [$productName, $quantity]) {
                $product = DB::table('products')->where('name', $productName)->first();
                $lineTotal = (float) $product->price * $quantity;
                $subtotal += $lineTotal;

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'line_total' => $lineTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('orders')->where('id', $orderId)->update([
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'updated_at' => now(),
            ]);
        }
    }
}
