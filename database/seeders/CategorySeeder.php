<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Technology', 'Travel', 'Food', 'Lifestyle', 'Business'];

        foreach ($categories as $name) {
            Category::factory()->create([
                'name' => $name,
                'slug' => str($name)->slug(),
            ]);
        }
    }
}
