@extends('layouts.app')

@section('title', 'New Borrowing')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.borrowings.index') }}" class="text-blue-600 hover:text-blue-800 mr-3">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <h1 class="text-2xl font-bold text-gray-800">New Borrowing</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.borrowings.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Book <span class="text-red-500">*</span>
                    </label>
                    <select id="book_id" name="book_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Select a book</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} - {{ $book->author }} ({{ $book->available_stock }} available)
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="member_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Student <span class="text-red-500">*</span>
                    </label>
                    <select id="member_id" name="member_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                        <option value="">Select a student</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('member_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->nama }} - {{ $student->nis }} ({{ $student->kelas }})
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Due Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" required
                           min="{{ now()->addDays(1)->format('Y-m-d') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    @error('due_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-1">Due date must be after today</p>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                              placeholder="Enter any notes about this borrowing">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle"></i>
                    <strong>Note:</strong> The borrowed date will be automatically set to today. 
                    Make sure the selected book and student data are correct before proceeding.
                </p>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.borrowings.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-hand-holding"></i> Borrow Book
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
