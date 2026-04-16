<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user()->student;
        
        $availableBooks = Book::where('available_stock', '>', 0)->count();
        $myBorrowings = Borrowing::where('member_id', $student->id)
            ->where('status', 'borrowed')
            ->count();
        
        $myActiveBorrowings = Borrowing::with('book')
            ->where('member_id', $student->id)
            ->where('status', 'borrowed')
            ->get();
        
        $myHistory = Borrowing::with('book')
            ->where('member_id', $student->id)
            ->where('status', 'returned')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        
        return view('siswa.dashboard', compact(
            'availableBooks',
            'myBorrowings',
            'myActiveBorrowings',
            'myHistory'
        ));
    }
    
    public function showAvailableBooks()
    {
        $books = Book::where('available_stock', '>', 0)
            ->with('category')
            ->paginate(10);
        
        return view('siswa.books.index', compact('books'));
    }
    
    public function borrowBook(Request $request, $bookId)
    {
        $student = Auth::user()->student;
        $book = Book::findOrFail($bookId);
        
        if ($book->available_stock <= 0) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam');
        }
        
        // Check if student already borrowed this book
        $existingBorrowing = Borrowing::where('member_id', $student->id)
            ->where('book_id', $bookId)
            ->where('status', 'borrowed')
            ->first();
            
        if ($existingBorrowing) {
            return back()->with('error', 'Anda sudah meminjam buku ini');
        }
        
        $borrowing = Borrowing::create([
            'book_id' => $bookId,
            'member_id' => $student->id,
            'borrowed_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed',
            'notes' => 'Dipinjam oleh siswa: ' . $student->nama,
        ]);
        
        $book->decrement('available_stock');
        
        return redirect()->route('siswa.dashboard')
            ->with('success', 'Buku berhasil dipinjam! Admin akan diberitahu.');
    }
    
    public function returnBook($borrowingId)
    {
        $student = Auth::user()->student;
        $borrowing = Borrowing::where('id', $borrowingId)
            ->where('member_id', $student->id)
            ->where('status', 'borrowed')
            ->firstOrFail();
        
        $borrowing->update([
            'returned_date' => now(),
            'status' => 'returned',
        ]);
        
        $borrowing->book->increment('available_stock');
        
        return redirect()->route('siswa.dashboard')
            ->with('success', 'Buku berhasil dikembalikan!');
    }
}
