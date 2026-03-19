<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── CREATE ADMIN USER ─────────────────────────────────────────────
                                                                        User::create([
            'name'     => 'Edwin Admin',
            'email'    => 'admin@edwinsmerchandise.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '08061286691',
            'address'  => '12 Commerce Street',
            'city'     => 'Abuja',
            'state'    => 'Abuja',
        ]);

        // ─── CREATE SAMPLE CUSTOMER ────────────────────────────────────────
        User::create([
            'name'     => 'Test Customer',
            'email'    => 'customer@test.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'phone'    => '08098765432',
            'address'  => '45 Sample Road',
            'city'     => 'Abuja',
            'state'    => 'FCT',
        ]);

        // ─── CREATE CATEGORIES ─────────────────────────────────────────────
        $categories = [
            [
                'name'        => "Men's Clothing",
                'slug'        => 'mens-clothing',
                'description' => 'Stylish clothing for men — shirts, trousers, jackets and more',
            ],
            [
                'name'        => "Women's Clothing",
                'slug'        => 'womens-clothing',
                'description' => 'Trendy fashion for women — dresses, tops, skirts and more',
            ],
            [
                'name'        => 'Electronics',
                'slug'        => 'electronics',
                'description' => 'Phones, laptops, accessories and gadgets',
            ],
            [
                'name'        => 'Footwear',
                'slug'        => 'footwear',
                'description' => 'Shoes, sneakers, sandals for all occasions',
            ],
            [
                'name'        => 'Accessories',
                'slug'        => 'accessories',
                'description' => 'Bags, belts, watches, jewellery and more',
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ─── CREATE SAMPLE PRODUCTS ────────────────────────────────────────
        $products = [
            // Men's Clothing (category_id = 1)
            [
                'category_id'       => 1,
                'name'              => 'Classic Slim Fit Shirt',
                'slug'              => 'classic-slim-fit-shirt',
                'sku'               => 'MCL-001',
                'short_description' => 'Premium cotton slim-fit shirt for formal and casual wear',
                'description'       => 'This timeless slim-fit shirt is crafted from 100% premium cotton. Perfect for office, dates, or casual outings. Available in multiple sizes and colors.',
                'price'             => 8500.00,
                'sale_price'        => 6800.00,
                'stock_quantity'    => 50,
                'brand'             => 'Edwin\'s Collection',
                'sizes'             => json_encode(['S', 'M', 'L', 'XL', 'XXL']),
                'colors'            => json_encode(['White', 'Blue', 'Black', 'Grey']),
                'is_featured'       => true,
            ],
            [
                'category_id'       => 1,
                'name'              => 'Cargo Jogger Pants',
                'slug'              => 'cargo-jogger-pants',
                'sku'               => 'MCL-002',
                'short_description' => 'Comfortable cargo jogger pants with multiple pockets',
                'description'       => 'Stylish cargo jogger pants made from durable cotton-polyester blend. Multiple pockets for convenience. Great for casual wear and outdoor activities.',
                'price'             => 12000.00,
                'sale_price'        => null,
                'stock_quantity'    => 35,
                'brand'             => 'UrbanWear',
                'sizes'             => json_encode(['S', 'M', 'L', 'XL']),
                'colors'            => json_encode(['Olive Green', 'Black', 'Khaki']),
                'is_featured'       => true,
            ],
            // Electronics (category_id = 3)
            [
                'category_id'       => 3,
                'name'              => 'Wireless Bluetooth Earbuds',
                'slug'              => 'wireless-bluetooth-earbuds',
                'sku'               => 'ELE-001',
                'short_description' => 'True wireless earbuds with noise cancellation',
                'description'       => 'Experience crystal-clear sound with these true wireless earbuds. Features active noise cancellation, 24-hour battery life with the charging case, and IPX5 water resistance.',
                'price'             => 25000.00,
                'sale_price'        => 19500.00,
                'stock_quantity'    => 20,
                'brand'             => 'SoundMax',
                'sizes'             => null,
                'colors'            => json_encode(['Black', 'White']),
                'is_featured'       => true,
            ],
            [
                'category_id'       => 3,
                'name'              => 'Smart Watch Pro',
                'slug'              => 'smart-watch-pro',
                'sku'               => 'ELE-002',
                'short_description' => 'Feature-packed smartwatch with health monitoring',
                'description'       => 'Track your fitness, receive notifications, and monitor your health with this advanced smartwatch. Features heart rate monitor, sleep tracking, GPS, and 7-day battery life.',
                'price'             => 45000.00,
                'sale_price'        => null,
                'stock_quantity'    => 15,
                'brand'             => 'TechTime',
                'sizes'             => null,
                'colors'            => json_encode(['Black', 'Silver', 'Rose Gold']),
                'is_featured'       => true,
            ],
            // Women's Clothing (category_id = 2)
            [
                'category_id'       => 2,
                'name'              => 'Floral Midi Dress',
                'slug'              => 'floral-midi-dress',
                'sku'               => 'WCL-001',
                'short_description' => 'Elegant floral midi dress for all occasions',
                'description'       => 'A beautiful floral print midi dress that transitions seamlessly from day to night. Made from breathable chiffon fabric with a flattering A-line silhouette.',
                'price'             => 15000.00,
                'sale_price'        => 11500.00,
                'stock_quantity'    => 30,
                'brand'             => 'Edwin\'s Collection',
                'sizes'             => json_encode(['XS', 'S', 'M', 'L', 'XL']),
                'colors'            => json_encode(['Red Floral', 'Blue Floral', 'Pink Floral']),
                'is_featured'       => true,
            ],
            // Footwear (category_id = 4)
            [
                'category_id'       => 4,
                'name'              => 'Classic Leather Sneakers',
                'slug'              => 'classic-leather-sneakers',
                'sku'               => 'FTW-001',
                'short_description' => 'Comfortable leather sneakers for everyday use',
                'description'       => 'Premium leather sneakers with cushioned insoles for all-day comfort. Versatile design pairs well with casual and semi-formal outfits.',
                'price'             => 22000.00,
                'sale_price'        => null,
                'stock_quantity'    => 25,
                'brand'             => 'StepStyle',
                'sizes'             => json_encode(['39', '40', '41', '42', '43', '44', '45']),
                'colors'            => json_encode(['White', 'Black', 'Brown']),
                'is_featured'       => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('Admin Login → admin@edwinsmerchandise.com / admin123');
    }
}