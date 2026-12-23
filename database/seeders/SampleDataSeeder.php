<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample suppliers
        $suppliers = [
            [
                'name' => 'PT. Elektronik Indonesia',
                'contact_info' => 'Jl. Sudirman No. 123, Jakarta',
                'phone' => '021-12345678',
                'email' => 'sales@elektronik.co.id',
            ],
            [
                'name' => 'CV. Mebel Jaya',
                'contact_info' => 'Jl. Ahmad Yani No. 45, Surabaya',
                'phone' => '031-87654321',
                'email' => 'info@mebeljaya.com',
            ],
            [
                'name' => 'Toko Alat Tulis Sejahtera',
                'contact_info' => 'Jl. Gatot Subroto No. 78, Bandung',
                'phone' => '022-55566677',
                'email' => 'contact@alattulis.com',
            ],
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::firstOrCreate(
                ['email' => $supplierData['email']],
                $supplierData
            );
        }

        // Create sample products
        $products = [
            [
                'name' => 'TV LED 42"',
                'category' => 'Elektronik',
                'unit_of_measure' => 'unit',
                'price_per_unit' => 2500000,
                'min_stock' => 10,
                'description' => 'Televisi LED 42 inch Full HD',
            ],
            [
                'name' => 'Laptop ASUS ROG',
                'category' => 'Elektronik',
                'unit_of_measure' => 'unit',
                'price_per_unit' => 15000000,
                'min_stock' => 5,
                'description' => 'Laptop gaming ASUS ROG series',
            ],
            [
                'name' => 'Meja Kantor',
                'category' => 'Furniture',
                'unit_of_measure' => 'unit',
                'price_per_unit' => 1500000,
                'min_stock' => 15,
                'description' => 'Meja kantor kayu jati ukuran 120x60cm',
            ],
            [
                'name' => 'Kursi Putar',
                'category' => 'Furniture',
                'unit_of_measure' => 'unit',
                'price_per_unit' => 800000,
                'min_stock' => 20,
                'description' => 'Kursi putar ergonomis dengan sandaran',
            ],
            [
                'name' => 'Kertas A4',
                'category' => 'Alat Tulis',
                'unit_of_measure' => 'rim',
                'price_per_unit' => 45000,
                'min_stock' => 50,
                'description' => 'Kertas A4 80gsm putih',
            ],
            [
                'name' => 'Pulpen',
                'category' => 'Alat Tulis',
                'unit_of_measure' => 'box',
                'price_per_unit' => 25000,
                'min_stock' => 30,
                'description' => 'Pulpen hitam (isi 12 pcs per box)',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::firstOrCreate(
                ['name' => $productData['name']],
                $productData
            );

            // Create initial inventory for each product
            Inventory::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'warehouse_location' => 'Gudang Utama - Rak A',
                ],
                [
                    'quantity' => rand(20, 100),
                    'reserved_quantity' => 0,
                    'entry_date' => Carbon::now()->subDays(rand(1, 30)),
                    'expiration_date' => in_array($product->category, ['Elektronik']) 
                        ? Carbon::now()->addYears(2) 
                        : null,
                    'batch_number' => 'BATCH-' . strtoupper(substr($product->category, 0, 3)) . '-' . rand(1000, 9999),
                ]
            );
        }
    }
}
