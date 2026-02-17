<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fiction',
                'slug' => 'fiction',
                'description' => 'Fictional books and novels',
            ],
            [
                'name' => 'Non-Fiction',
                'slug' => 'non-fiction',
                'description' => 'Non-fictional and educational books',
           ],
            [
                'name' => 'Science & Technology',
                'slug' => 'science-technology',
                'description' => 'Books about science, technology, and innovation',
            ],
            [
                'name' => 'Business & Economics',
                'slug' => 'business-economics',
                'description' => 'Business, finance, and economics books',
            ],
            [
                'name' => 'Self-Help',
                'slug' => 'self-help',
                'description' => 'Personal development and self-improvement books',
            ],
            [
                'name' => 'Children & Young Adult',
                'slug' => 'children-young-adult',
                'description' => 'Books for children and young adults',
            ],
            [
                'name' => 'History & Biography',
                'slug' => 'history-biography',
                'description' => 'Historical books and biographies',
            ],
            [
                'name' => 'Romance',
                'slug' => 'romance',
                'description' => 'Romance novels and love stories',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
