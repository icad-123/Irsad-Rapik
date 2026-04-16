@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Total Books</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_books'] }}</p>
            </div>
            <i class="fas fa-book text-3xl text-blue-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Total Members</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['total_members'] }}</p>
            </div>
            <i class="fas fa-users text-3xl text-green-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Categories</h3>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['total_categories'] }}</p>
            </div>
            <i class="fas fa-tags text-3xl text-purple-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Active Borrowings</h3>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['active_borrowings'] }}</p>
            </div>
            <i class="fas fa-exchange-alt text-3xl text-orange-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Overdue Books</h3>
                <p class="text-3xl font-bold text-red-600">{{ $stats['overdue_borrowings'] }}</p>
            </div>
            <i class="fas fa-exclamation-triangle text-3xl text-red-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-700">Available Books</h3>
                <p class="text-3xl font-bold text-teal-600">{{ $stats['available_books'] }}</p>
            </div>
            <i class="fas fa-check-circle text-3xl text-teal-400"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-clock"></i> Recent Borrowings
        </h2>
        <div class="space-y-3">
            @forelse($recent_borrowings as $borrowing)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <div>
                        <p class="font-medium">{{ $borrowing->book->title }}</p>
                        <p class="text-sm text-gray-600">{{ $borrowing->member->name }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($borrowing->status == 'borrowed') bg-blue-100 text-blue-800
                            @elseif($borrowing->status == 'returned') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $borrowing->status }}
                        </span>
                        <p class="text-xs text-gray-500">{{ $borrowing->borrowed_date }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No recent borrowings</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-star"></i> Popular Books
        </h2>
        <div class="space-y-3">
            @forelse($popular_books as $book)
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <div>
                        <p class="font-medium">{{ $book->title }}</p>
                        <p class="text-sm text-gray-600">{{ $book->author }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium">{{ $book->borrowings_count }} borrowings</p>
                        <p class="text-xs text-gray-500">{{ $book->available_stock }}/{{ $book->stock }} available</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No popular books yet</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
