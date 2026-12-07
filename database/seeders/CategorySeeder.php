<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(
            ['name' => 'Private Room'],
            [
                'description' => 'A private room for individual student accommodation.',
            ]
        );

        Category::firstOrCreate(
            ['name' => 'Shared Bed Space'],
            [
                'description' => 'An individual bed space in a shared student room.',
            ]
        );
    }
}
