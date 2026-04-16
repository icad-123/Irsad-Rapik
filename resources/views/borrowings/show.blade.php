@extends('layouts.app')

@section('title', 'Borrowing Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.borrowings.index') }}" class="text-blue-600 hover:text-blue-800 mr-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Borrowing Details</h1>
        </div>
        <div class="flex space-x-3">
            @if($borrowing->status == 'borrowed')
                <form action="{{ route('admin.borrowings.return', $borrowing) }}" method="POST" onsubmit="return confirm('Mark this book as returned?')">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                        <i class="fas fa-check"></i> Return Book
                    </button>
                </form>
            @endif
            <form action="{{ route('admin.borrowings.destroy', $borrowing) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this borrowing record?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Borrowing Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Borrowed Date</p>
                        <p class="font-medium">{{ $borrowing->borrowed_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Due Date</p>
                        <p class="font-medium">{{ $borrowing->due_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Returned Date</p>
                        <p class="font-medium">{{ $borrowing->returned_date?->format('M d, Y') ?? 'Not returned yet' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        @if($borrowing->status == 'borrowed')
                            @if($borrowing->isOverdue())
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Overdue
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Borrowed
                                </span>
                            @endif
                        @elseif($borrowing->status == 'returned')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Returned
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Overdue
                            </span>
                        @endif
                    </div>
                </div>

                @if($borrowing->notes)
                    <div class="mt-6">
                        <p class="text-sm text-gray-500 mb-2">Notes</p>
                        <p class="text-gray-700">{{ $borrowing->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Book Information</h2>
                
                <div class="flex items-start space-x-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-medium text-gray-900">{{ $borrowing->book->title }}</h3>
                        <p class="text-gray-600 mt-1">{{ $borrowing->book->author }}</p>
                        <div class="mt-3 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">ISBN</p>
                                <p class="font-medium">{{ $borrowing->book->isbn }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Category</p>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $borrowing->book->category->name }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Stock Status</p>
                                <p class="font-medium">{{ $borrowing->book->available_stock }}/{{ $borrowing->book->stock }} available</p>
                            </div>
                            @if($borrowing->book->publisher)
                                <div>
                                    <p class="text-sm text-gray-500">Publisher</p>
                                    <p class="font-medium">{{ $borrowing->book->publisher }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="font-medium">{{ $borrowing->student->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">NIS</p>
                        <p class="font-medium">{{ $borrowing->student->nis }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Class</p>
                        <p class="font-medium">{{ $borrowing->student->kelas }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Username</p>
                        <p class="font-medium">{{ $borrowing->student->user->username ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.books.show', $borrowing->book) }}" 
                       class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        <i class="fas fa-book"></i> View Book Details
                    </a>
                    <a href="{{ route('admin.members.show', $borrowing->student) }}" 
                       class="w-full block text-center bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                        <i class="fas fa-user"></i> View Student Details
                    </a>
                </div>
            </div>

            @if($borrowing->isOverdue())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-sm text-red-800">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Overdue:</strong> This book was due on {{ $borrowing->due_date->format('M d, Y') }}.
                        Please contact the student to return the book.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
