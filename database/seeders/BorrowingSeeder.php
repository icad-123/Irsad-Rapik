<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use Carbon\Carbon;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Book::all();
        $members = Member::where('status', 'active')->get();
        
        $borrowings = [
            [
                'book_id' => $books->where('title', 'The Great Gatsby')->first()->id,
                'member_id' => $members->where('member_number', 'M001')->first()->id,
                'borrowed_date' => Carbon::now()->subDays(10)->toDateString(),
                'due_date' => Carbon::now()->subDays(3)->toDateString(),
                'returned_date' => null,
                'status' => 'borrowed',
                'notes' => 'Member requested this classic novel for literature class.',
            ],
            [
                'book_id' => $books->where('title', '1984')->first()->id,
                'member_id' => $members->where('member_number', 'M002')->first()->id,
                'borrowed_date' => Carbon::now()->subDays(15)->toDateString(),
                'due_date' => Carbon::now()->subDays(8)->toDateString(),
                'returned_date' => Carbon::now()->subDays(5)->toDateString(),
                'status' => 'returned',
                'notes' => 'Returned early, found the book very interesting.',
            ],
            [
                'book_id' => $books->where('title', 'Dune')->first()->id,
                'member_id' => $members->where('member_number', 'M003')->first()->id,
                'borrowed_date' => Carbon::now()->subDays(5)->toDateString(),
                'due_date' => Carbon::now()->addDays(9)->toDateString(),
                'returned_date' => null,
                'status' => 'borrowed',
                'notes' => 'Science fiction enthusiast, excited to read this classic.',
            ],
            [
                'book_id' => $books->where('title', 'To Kill a Mockingbird')->first()->id,
                'member_id' => $members->where('member_number', 'M005')->first()->id,
                'borrowed_date' => Carbon::now()->subDays(20)->toDateString(),
                'due_date' => Carbon::now()->subDays(13)->toDateString(),
                'returned_date' => Carbon::now()->subDays(12)->toDateString(),
                'status' => 'returned',
                'notes' => 'Required reading for book club discussion.',
            ],
            [
                'book_id' => $books->where('title', 'The Da Vinci Code')->first()->id,
                'member_id' => $members->where('member_number', 'M001')->first()->id,
                'borrowed_date' => Carbon::now()->subDays(7)->toDateString(),
                'due_date' => Carbon::now()->addDays(7)->toDateString(),
                'returned_date' => null,
                'status' => 'borrowed',
                'notes' => 'Mystery thriller fan, looking forward to reading this.',
            ],
        ];

        foreach ($borrowings as $borrowing) {
            Borrowing::create($borrowing);
            
            // Update book stock based on borrowing status
            $book = Book::find($borrowing['book_id']);
            if ($borrowing['status'] === 'borrowed') {
                $book->decrement('available_stock');
            }
        }
    }
}
