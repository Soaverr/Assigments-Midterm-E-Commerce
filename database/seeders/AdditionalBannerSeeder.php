<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class AdditionalBannerSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Fresh Fruits, Fresh Start',
                'subtitle' => 'Brighten your basket with hand-picked seasonal fruits.',
                'image' => 'banners/banner-fruits.svg',
                'background_color' => '#e85d04',
                'link' => '/products',
                'sort_order' => 4,
                'status' => true,
            ],
            [
                'title' => 'Dairy Goodness Every Day',
                'subtitle' => 'Creamy milk, farm eggs and more delivered fresh.',
                'image' => 'banners/banner-dairy.svg',
                'background_color' => '#277da1',
                'link' => '/products',
                'sort_order' => 5,
                'status' => true,
            ],
            [
                'title' => 'Stock Up on Snacks',
                'subtitle' => 'Tasty picks for movie nights, school and every craving.',
                'image' => 'banners/banner-snacks.svg',
                'background_color' => '#7b2cbf',
                'link' => '/products',
                'sort_order' => 6,
                'status' => true,
            ],
            [
                'title' => 'Stay Refreshed',
                'subtitle' => 'Cool drinks and everyday essentials at great prices.',
                'image' => 'banners/banner-drinks.svg',
                'background_color' => '#0077b6',
                'link' => '/products',
                'sort_order' => 7,
                'status' => true,
            ],
        ];

        foreach ($items as $item) {
            Banner::updateOrCreate(
                ['sort_order' => $item['sort_order']],
                $item,
            );
        }
    }
}
