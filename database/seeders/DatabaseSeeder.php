<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Seller;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction'],
            ['name' => 'Non-Fiction'],
            ['name' => 'Science & Technology'],
            ['name' => 'Business & Economics'],
            ['name' => 'Self-Help'],
            ['name' => 'Biography & Memoir'],
            ['name' => 'History'],
            ['name' => 'Childrens Books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@bookify.com',
            'phone' => '+1234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Sample Buyers
        $buyers = [
            [
                'name' => 'John Doe',
                'email' => 'buyer@example.com',
                'phone' => '+1234567891',
                'password' => Hash::make('password'),
                'role' => 'buyer',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '+1234567892',
                'password' => Hash::make('password'),
                'role' => 'buyer',
            ],
        ];

        foreach ($buyers as $buyer) {
            User::create($buyer);
        }

        // Create Sample Sellers with Books
        $sellersData = [
            [
                'user' => [
                    'name' => 'BookWorld Store',
                    'email' => 'seller@example.com',
                    'phone' => '+1234567893',
                    'password' => Hash::make('password'),
                    'role' => 'seller',
                ],
                'seller' => [
                    'business_name' => 'BookWorld',
                    'description' => 'Your trusted source for quality books since 2020',
                    'status' => 'active',
                ],
                'books' => [
                    [
                        'title' => 'The Great Gatsby',
                        'author' => 'F. Scott Fitzgerald',
                        'category_id' => 1,
                        'description' => 'A classic American novel set in the Jazz Age',
                        'isbn' => '9780743273565',
                        'price' => 12.99,
                        'stock' => 10,
                        'status' => 'active',
                    ],
                    [
                        'title' => 'To Kill a Mockingbird',
                        'author' => 'Harper Lee',
                        'category_id' => 1,
                        'description' => 'A gripping tale of racial injustice and childhood innocence',
                        'isbn' => '9780061120084',
                        'price' => 14.99,
                        'stock' => 8,
                        'status' => 'active',
                    ],
                    [
                        'title' => 'Sapiens',
                        'author' => 'Yuval Noah Harari',
                        'category_id' => 2,
                        'description' => 'A brief history of humankind',
                        'isbn' => '9780062316097',
                        'price' => 18.99,
                        'stock' => 15,
                        'status' => 'active',
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Classic Books Co',
                    'email' => 'classics@example.com',
                    'phone' => '+1234567894',
                    'password' => Hash::make('password'),
                    'role' => 'seller',
                ],
                'seller' => [
                    'business_name' => 'Classic Books Company',
                    'description' => 'Specializing in timeless classics and rare editions',
                    'status' => 'active',
                ],
                'books' => [
                    [
                        'title' => '1984',
                        'author' => 'George Orwell',
                        'category_id' => 1,
                        'description' => 'A dystopian social science fiction novel',
                        'isbn' => '9780451524935',
                        'price' => 13.99,
                        'stock' => 12,
                        'status' => 'active',
                    ],
                    [
                        'title' => 'Pride and Prejudice',
                        'author' => 'Jane Austen',
                        'category_id' => 1,
                        'description' => 'A romantic novel of manners',
                        'isbn' => '9780141439518',
                        'price' => 11.99,
                        'stock' => 20,
                        'status' => 'active',
                    ],
                ],
            ],
            [
                'user' => [
                    'name' => 'Tech Books Hub',
                    'email' => 'techbooks@example.com',
                    'phone' => '+1234567895',
                    'password' => Hash::make('password'),
                    'role' => 'seller',
                ],
                'seller' => [
                    'business_name' => 'Tech Books Hub',
                    'description' => 'Latest technology and programming books',
                    'status' => 'active',
                ],
                'books' => [
                    [
                        'title' => 'Clean Code',
                        'author' => 'Robert C. Martin',
                        'category_id' => 3,
                        'description' => 'A handbook of agile software craftsmanship',
                        'isbn' => '9780132350884',
                        'price' => 29.99,
                        'stock' => 7,
                        'status' => 'active',
                    ],
                    [
                        'title' => 'The Pragmatic Programmer',
                        'author' => 'Andrew Hunt, David Thomas',
                        'category_id' => 3,
                        'description' => 'Your journey to mastery',
                        'isbn' => '9780135957059',
                        'price' => 34.99,
                        'stock' => 5,
                        'status' => 'active',
                    ],
                    [
                        'title' => 'Thinking, Fast and Slow',
                        'author' => 'Daniel Kahneman',
                        'category_id' => 4,
                        'description' => 'The two systems that drive the way we think',
                        'isbn' => '9780374533557',
                        'price' => 16.99,
                        'stock' => 10,
                        'status' => 'active',
                    ],
                ],
            ],
        ];

        foreach ($sellersData as $sellerData) {
            // Create user
            $user = User::create($sellerData['user']);
            
            // Create seller profile
            $seller = $user->seller()->create($sellerData['seller']);
            
            // Create books
            foreach ($sellerData['books'] as $bookData) {
                $bookData['seller_id'] = $seller->id;
                Book::create($bookData);
            }
        }

        $this->command->info('Sample data seeded successfully!');
        $this->command->line('');
        $this->command->info('You can login with:');
        $this->command->line('Admin: admin@bookify.com / password');
        $this->command->line('Buyer: buyer@example.com / password');
        $this->command->line('Seller: seller@example.com / password');
    }
}
