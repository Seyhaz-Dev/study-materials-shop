<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Mathematics Book',
                'description' => 'Basic mathematics book',
                'price' => 5.00,
                'image' => 'https://placehold.co/400x300?text=Math',
            ],
            [
                'name' => 'Blue Pen',
                'description' => 'High quality blue pen',
                'price' => 1.50,
                'image' => 'https://placehold.co/400x300?text=Pen',
            ],
            [
                'name' => 'Student Backpack',
                'description' => 'Durable school backpack',
                'price' => 18.00,
                'image' => 'https://placehold.co/400x300?text=Bag',
            ],
            [
                'name' => 'Drawing Notebook',
                'description' => 'Notebook for drawing',
                'price' => 3.50,
                'image' => 'https://placehold.co/400x300?text=Notebook',
            ],
            [
                'name' => 'English Book',
                'description' => 'English learning book',
                'price' => 6.00,
                'image' => 'https://placehold.co/400x300?text=English',
            ],
            [
                'name' => 'Pencil',
                'description' => 'HB writing pencil',
                'price' => 0.50,
                'image' => 'https://placehold.co/400x300?text=Pencil',
            ],
            [
                'name' => 'School Ruler',
                'description' => '30cm plastic ruler',
                'price' => 1.00,
                'image' => 'https://placehold.co/400x300?text=Ruler',
            ],
            [
                'name' => 'Calculator',
                'description' => 'Scientific calculator',
                'price' => 12.00,
                'image' => 'https://placehold.co/400x300?text=Calculator',
            ],
            [
                'name' => 'School Shoes',
                'description' => 'Comfortable school shoes',
                'price' => 20.00,
                'image' => 'https://placehold.co/400x300?text=Shoes',
            ],
            [
                'name' => 'School Uniform',
                'description' => 'Student school uniform',
                'price' => 15.00,
                'image' => 'https://placehold.co/400x300?text=Uniform',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}