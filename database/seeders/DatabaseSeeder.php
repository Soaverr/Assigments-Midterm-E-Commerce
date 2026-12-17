<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smartgrocery.kh'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role' => UserRole::Admin,
                'phone' => '0123456789',
            ]3
        );

        User::updateOrCreate(
            ['email' => 'customer@smartgrocery.kh'],
            [
                'name' => 'John Doe',
                'password' => 'password',
                'role' => UserRole::Customer,
                'phone' => '0987654321',
                'address' => 'Phnom Penh, Cambodia',
            ]
        );

        $categories = [
            ['name' => 'Fruits & Vegetables', 'sort_order' => 1],
            ['name' => 'Dairy & Eggs', 'sort_order' => 2],
            ['name' => 'Beverages', 'sort_order' => 3],
            ['name' => 'Snacks', 'sort_order' => 4],
            ['name' => 'Household', 'sort_order' => 5],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [...$data, 'slug' => Str::slug($data['name']), 'status' => true, 'description' => 'Fresh ' . $data['name']]
            );
        }

        $products = [
            ['category' => 'fruits-vegetables', 'name' => 'Fresh Apple', 'price' => 2.50, 'discount_price' => 2.20, 'is_featured' => true, 'is_popular' => true],
            ['category' => 'fruits-vegetables', 'name' => 'Organic Banana', 'price' => 1.80, 'discount_price' => null, 'is_featured' => true],
            ['category' => 'dairy-eggs', 'name' => 'Fresh Milk 1L', 'price' => 2.99, 'discount_price' => 2.49, 'is_popular' => true],
            ['category' => 'dairy-eggs', 'name' => 'Farm Eggs (12)', 'price' => 3.50, 'discount_price' => null],
            ['category' => 'beverages', 'name' => 'Mineral Water 1.5L', 'price' => 0.75, 'discount_price' => null, 'is_popular' => true],
            ['category' => 'beverages', 'name' => 'Orange Juice 1L', 'price' => 3.25, 'discount_price' => 2.99, 'is_featured' => true],
            ['category' => 'snacks', 'name' => 'Potato Chips', 'price' => 1.99, 'discount_price' => null],
            ['category' => 'household', 'name' => 'Dish Soap', 'price' => 2.40, 'discount_price' => 2.10],
        ];

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category'])->first();
            if (! $category) {
                continue;
            }

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'slug' => Str::slug($data['name']),
                    'description' => 'High quality ' . $data['name'] . ' delivered fresh to your door.',
                    'price' => $data['price'],
                    'discount_price' => $data['discount_price'],
                    'status' => true,
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_popular' => $data['is_popular'] ?? false,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'placeholders/product.svg',
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }

        $this->call(BannerSeeder::class);
    }
}
