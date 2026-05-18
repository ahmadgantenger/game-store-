<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Action', 'description' => 'Game dengan aksi penuh'],
            ['name' => 'RPG', 'description' => 'Role-Playing Game'],
            ['name' => 'Strategy', 'description' => 'Game strategi'],
            ['name' => 'Adventure', 'description' => 'Game petualangan'],
            ['name' => 'Puzzle', 'description' => 'Game puzzle'],
            ['name' => 'Sports', 'description' => 'Game olahraga'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
