@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.books.index') }}" class="text-blue-600 hover:text-blue-800 mr-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h1 class="text-2xl font-bold text-gray-800">{{ $book->title }}</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.books.edit', $book) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?')">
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
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Book Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Title</p>
                        <p class="font-medium">{{ $book->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Author</p>
                        <p class="font-medium">{{ $book->author }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">ISBN</p>
                        <p class="font-medium">{{ $book->isbn }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Category</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $book->category->name }}
                        </span>
                    </div>
                    @if($book->publisher)
                        <div>
                            <p class="text-sm text-gray-500">Publisher</p>
                            <p class="font-medium">{{ $book->publisher }}</p>
                        </div>
                    @endif
                    @if($book->publication_year)
                        <div>
                            <p class="text-sm text-gray-500">Publication Year</p>
                            <p class="font-medium">{{ $book->publication_year }}</p>
                        </div>
                    @endif
                </div>

                @if($book->description)
                    <div class="mt-6">
                        <p class="text-sm text-gray-500 mb-2">Description</p>
                        <p class="text-gray-700">{{ $book->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Stock Information</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Stock</span>
                        <span class="font-semibold">{{ $book->stock }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Available</span>
                        <span class="font-semibold text-green-600">{{ $book->available_stock }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Borrowed</span>
                        <span class="font-semibold text-orange-600">{{ $book->stock - $book->available_stock }}</span>
                    </div>
                </div>

                <div class="mt-4">
                    @if($book->available_stock > 0)
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i> Available
                        </span>
                    @else
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i> Unavailable
                        </span>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.borrowings.create', ['book_id' => $book->id]) }}" 
                       class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition @if($book->available_stock == 0) opacity-50 cursor-not-allowed @endif"
                       @if($book->available_stock == 0) disabled @endif>
                        <i class="fas fa-hand-holding"></i> Borrow This Book
                    </a>
                    <a href="{{ route('admin.borrowings.index', ['book_id' => $book->id]) }}" 
                       class="w-full block text-center bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                        <i class="fas fa-history"></i> View Borrowing History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
