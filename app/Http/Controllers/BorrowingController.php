<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Student;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'student'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = Book::where('available_stock', '>', 0)->get();
        $students = Student::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', 'siswa');
            })
            ->get();

        return view('borrowings.create', compact('books', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::find($request->book_id);
        if (!$book->isAvailable()) {
            return redirect()->back()
                ->with('error', 'Book is not available for borrowing.');
        }

        Borrowing::create([
            'book_id' => $request->book_id,
            'member_id' => $request->member_id,
            'borrowed_date' => now()->toDateString(),
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'borrowed',
        ]);

        $book->decrement('available_stock');

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'student.user']);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        return redirect()->route('admin.borrowings.show', $borrowing);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->isReturned()) {
            return redirect()->route('admin.borrowings.index')
                ->with('error', 'Book has already been returned.');
        }

        $borrowing->update([
            'returned_date' => now()->toDateString(),
            'status' => 'returned',
        ]);

        $borrowing->book->increment('available_stock');

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'borrowed') {
            $borrowing->book->increment('available_stock');
        }

        $borrowing->delete();
        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Borrowing record deleted successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->isReturned()) {
            return redirect()->route('admin.borrowings.index')
                ->with('error', 'Book has already been returned.');
        }

        $borrowing->update([
            'returned_date' => now()->toDateString(),
            'status' => 'returned',
        ]);

        $borrowing->book->increment('available_stock');

        return redirect()->route('admin.borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}
