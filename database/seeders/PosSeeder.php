<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $food = Category::firstOrCreate(['name' => 'Food'], ['description' => 'Food items']);
        $drinks = Category::firstOrCreate(['name' => 'Drinks'], ['description' => 'Beverages']);
        $snacks = Category::firstOrCreate(['name' => 'Snacks'], ['description' => 'Snack items']);
        $household = Category::firstOrCreate(['name' => 'Household'], ['description' => 'Household items']);

        // Suppliers
        $supplier1 = Supplier::firstOrCreate(['name' => 'ABC Supplier'], [
            'phone' => '012345678',
            'email' => 'abc@supplier.com',
            'address' => 'Phnom Penh, Cambodia'
        ]);
        $supplier2 = Supplier::firstOrCreate(['name' => 'XYZ Trading'], [
            'phone' => '098765432',
            'email' => 'xyz@trading.com',
            'address' => 'Siem Reap, Cambodia'
        ]);

        // Products
        $products = [
            ['name' => 'Rice (5kg)', 'category_id' => $food->id, 'supplier_id' => $supplier1->id, 'price' => 12.50, 'stock' => 100, 'barcode' => 'RICE001'],
            ['name' => 'Cooking Oil (1L)', 'category_id' => $food->id, 'supplier_id' => $supplier1->id, 'price' => 3.50, 'stock' => 80, 'barcode' => 'OIL001'],
            ['name' => 'Coca Cola (330ml)', 'category_id' => $drinks->id, 'supplier_id' => $supplier2->id, 'price' => 1.00, 'stock' => 200, 'barcode' => 'COKE001'],
            ['name' => 'Water Bottle (1.5L)', 'category_id' => $drinks->id, 'supplier_id' => $supplier2->id, 'price' => 0.75, 'stock' => 150, 'barcode' => 'WATER001'],
            ['name' => 'Instant Noodles', 'category_id' => $snacks->id, 'supplier_id' => $supplier1->id, 'price' => 0.50, 'stock' => 300, 'barcode' => 'NOODLE001'],
            ['name' => 'Chips (100g)', 'category_id' => $snacks->id, 'supplier_id' => $supplier2->id, 'price' => 1.25, 'stock' => 120, 'barcode' => 'CHIPS001'],
            ['name' => 'Laundry Soap', 'category_id' => $household->id, 'supplier_id' => $supplier1->id, 'price' => 2.00, 'stock' => 60, 'barcode' => 'SOAP001'],
            ['name' => 'Shampoo (200ml)', 'category_id' => $household->id, 'supplier_id' => $supplier2->id, 'price' => 3.00, 'stock' => 45, 'barcode' => 'SHAMP001'],
            ['name' => 'Coffee (200g)', 'category_id' => $drinks->id, 'supplier_id' => $supplier1->id, 'price' => 4.50, 'stock' => 90, 'barcode' => 'COFFEE001'],
            ['name' => 'Biscuits (250g)', 'category_id' => $snacks->id, 'supplier_id' => $supplier2->id, 'price' => 1.75, 'stock' => 110, 'barcode' => 'BISC001'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['barcode' => $product['barcode']], $product);
        }

        // Users
        User::firstOrCreate(['email' => 'admin@pos.com'], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        User::firstOrCreate(['email' => 'cashier@pos.com'], [
            'name' => 'Cashier',
            'password' => Hash::make('password'),
            'role' => 'cashier'
        ]);

        $this->command->info('POS data seeded successfully!');
    }
}
