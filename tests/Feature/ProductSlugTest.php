<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_unique_slugs_for_duplicate_product_names(): void
    {
        $category = Category::create([
            'name' => 'Main Category',
            'slug' => 'main-category',
            'status' => true,
            'sort_order' => 1,
        ]);

        $first = Product::create([
            'category_id' => $category->id,
            'name' => 'Spicy Fried Chicken',
            'description' => 'Hot chicken',
            'price' => 3.00,
            'discount_price' => 1.00,
            'stock' => 10,
            'status' => true,
            'is_featured' => false,
            'is_popular' => false,
        ]);

        $second = Product::create([
            'category_id' => $category->id,
            'name' => 'Spicy Fried Chicken',
            'description' => 'Another hot chicken',
            'price' => 4.00,
            'discount_price' => 2.00,
            'stock' => 5,
            'status' => true,
            'is_featured' => false,
            'is_popular' => false,
        ]);

        $this->assertSame('spicy-fried-chicken', $first->slug);
        $this->assertSame('spicy-fried-chicken-1', $second->slug);
    }
}
