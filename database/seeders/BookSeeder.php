<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '978-0-7432-7356-5',
                'category_id' => $categories->where('name', 'Fiction')->first()->id,
                'description' => 'A classic American novel set in the Jazz Age.',
                'stock' => 5,
                'available_stock' => 5,
                'publication_year' => 1925,
                'publisher' => 'Scribner',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '978-0-06-112008-4',
                'category_id' => $categories->where('name', 'Fiction')->first()->id,
                'description' => 'A gripping tale of racial injustice and childhood innocence.',
                'stock' => 3,
                'available_stock' => 3,
                'publication_year' => 1960,
                'publisher' => 'J.B. Lippincott & Co.',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '978-0-452-28423-4',
                'category_id' => $categories->where('name', 'Science Fiction')->first()->id,
                'description' => 'A dystopian social science fiction novel.',
                'stock' => 4,
                'available_stock' => 4,
                'publication_year' => 1949,
                'publisher' => 'Secker & Warburg',
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'isbn' => '978-0-441-17271-9',
                'category_id' => $categories->where('name', 'Science Fiction')->first()->id,
                'description' => 'A science fiction novel set in a distant future amidst a feudal interstellar society.',
                'stock' => 2,
                'available_stock' => 2,
                'publication_year' => 1965,
                'publisher' => 'Chilton Books',
            ],
            [
                'title' => 'The Da Vinci Code',
                'author' => 'Dan Brown',
                'isbn' => '978-0-385-50420-5',
                'category_id' => $categories->where('name', 'Mystery & Thriller')->first()->id,
                'description' => 'A mystery thriller novel involving a conspiracy within the Catholic Church.',
                'stock' => 6,
                'available_stock' => 6,
                'publication_year' => 2003,
                'publisher' => 'Doubleday',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
