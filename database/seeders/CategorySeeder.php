<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(
            ['name' => 'Electronics'],
            ['description' => 'Electronic devices and gadgets']
        );
        Category::firstOrCreate(
            ['name' => 'Furniture'],
            ['description' => 'Home and office furniture']
        );
        Category::firstOrCreate(
            ['name' => 'Sports Equipment'],
            ['description' => 'Equipment for various sports activities']
        );
    }
}
