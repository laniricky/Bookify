<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Seller;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = Seller::all();
        
        if ($sellers->isEmpty()) {
            return;
        }

        $books = [
            [
                'seller_id' => 1,
                'category_id' => 1, // Fiction
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'description' => 'A classic American novel set in the Jazz Age, exploring themes of decadence, idealism, and excess.',
                'isbn' => '9780743273565',
                'price' => 15.99,
                'stock' => 25,
            ],
            [
                'seller_id' => 1,
                'category_id' => 1,
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'A gripping tale of racial injustice and childhood innocence in the American South.',
                'isbn' => '9780061120084',
                'price' => 14.99,
                'stock' => 30,
            ],
            [
                'seller_id' => 2,
                'category_id' => 3, // Science & Technology
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'A handbook of agile software craftsmanship for writing better code.',
                'isbn' => '9780132350884',
                'price' => 45.00,
                'stock' => 15,
            ],
            [
                'seller_id' => 2,
                'category_id' => 3,
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt and David Thomas',
                'description' => 'Your journey to mastery in software development.',
                'isbn' => '9780135957059',
                'price' => 49.99,
                'stock' => 20,
            ],
            [
                'seller_id' => 3,
                'category_id' => 4, // Business & Economics
                'title' => 'Rich Dad Poor Dad',
                'author' => 'Robert Kiyosaki',
                'description' => 'What the rich teach their kids about money that the poor and middle class do not.',
                'isbn' => '9781612680194',
                'price' => 12.99,
                'stock' => 40,
            ],
            [
                'seller_id' => 3,
                'category_id' => 5, // Self-Help
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'description' => 'An easy and proven way to build good habits and break bad ones.',
                'isbn' => '9780735211292',
                'price' => 16.99,
                'stock' => 35,
            ],
            [
                'seller_id' => 1,
                'category_id' => 7, // History & Biography
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'description' => 'A brief history of humankind from the Stone Age to the modern age.',
                'isbn' => '9780062316097',
                'price' => 18.99,
                'stock' => 28,
            ],
            [
                'seller_id' => 2,
                'category_id' => 8, // Romance
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'description' => 'A romantic novel of manners set in Georgian England.',
                'isbn' => '9780141439518',
                'price' => 10.99,
                'stock' => 22,
            ],
            [
                'seller_id' => 3,
                'category_id' => 6, // Children & Young Adult
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'description' => 'The first book in the beloved Harry Potter series.',
                'isbn' => '9780747532699',
                'price' => 19.99,
                'stock' => 50,
            ],
            [
                'seller_id' => 1,
                'category_id' => 2, // Non-Fiction
                'title' => 'Educated',
                'author' => 'Tara Westover',
                'description' => 'A memoir about a young woman who grows up in a strict and abusive household.',
                'isbn' => '9780399590504',
                'price' => 17.50,
                'stock' => 18,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
