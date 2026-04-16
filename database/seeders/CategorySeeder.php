<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'description' => 'Novels, short stories, and literary fiction'],
            ['name' => 'Non-Fiction', 'description' => 'Biographies, history, science, and factual books'],
            ['name' => 'Science Fiction', 'description' => 'Sci-fi novels and speculative fiction'],
            ['name' => 'Mystery & Thriller', 'description' => 'Detective stories, mysteries, and thrillers'],
            ['name' => 'Romance', 'description' => 'Romantic novels and love stories'],
            ['name' => 'Children Books', 'description' => 'Books for children and young readers'],
            ['name' => 'Educational', 'description' => 'Textbooks and educational materials'],
            ['name' => 'Technology', 'description' => 'Computer science, programming, and technology books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
