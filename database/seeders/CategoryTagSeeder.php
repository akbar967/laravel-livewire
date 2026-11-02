<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

class CategoryTagSeeder extends Seeder
{
    public function run(): void
    {
        // Seeding Kategori
        $categories = [
            ['name' => 'Technology', 'color' => '#3b82f6'],
            ['name' => 'Business', 'color' => '#10b981'],
            ['name' => 'Lifestyle', 'color' => '#f59e0b'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Seeding Tag
        $tags = ['Laravel', 'JavaScript', 'Productivity', 'PHP'];

        foreach ($tags as $tagName) {
            Tag::create(['name' => $tagName]);
        }
    }
}