<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Authors
        $authors = Author::factory(10)->create();

        // Categories
        $fixedCategories = [
            ['name' => 'Fantasy'],
            ['name' => 'Science Fiction'],
        ];

        foreach ($fixedCategories as $category) {
            Category::firstOrCreate($category);
        }

        Category::factory()->count(3)->create();

        // Books
        Book::factory(50)->create();
    }
}
