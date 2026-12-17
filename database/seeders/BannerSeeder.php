<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::query()->delete();

        $items = [
            [
                'title' => 'Fresh Organic Groceries',
                'subtitle' => 'Farm-to-table quality. Up to 30% off on fruits & vegetables today.',
                'image' => 'banners/banner-fresh.svg',
                'background_color' => '#2e7d32',
                'link' => '/products',
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'title' => 'Free Delivery in Phnom Penh',
                'subtitle' => 'Order over $50 and get free same-day delivery to your doorstep.',
                'image' => 'banners/banner-delivery.svg',
                'background_color' => '#00897b',
                'link' => '/products',
                'sort_order' => 2,
                'status' => true,
            ],
            [
                'title' => 'Weekend Mega Sale',
                'subtitle' => 'Save big on dairy, snacks & beverages. Limited time only!',
                'image' => 'banners/banner-sale.svg',
                'background_color' => '#ef6c00',
                'link' => '/products',
                'sort_order' => 3,
                'status' => true,
            ],
        ];

        foreach ($items as $item) {
            Banner::create($item);
        }
    }
}
