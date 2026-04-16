@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Siswa</h1>
        <p class="text-gray-600 mt-2">Selamat datang, {{ Auth::user()->student->nama }}!</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Buku Tersedia</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $availableBooks }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-book-open text-3xl text-blue-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Sedang Dipinjam</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $myBorrowings }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-hand-holding text-3xl text-yellow-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Dikembalikan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $myHistory->count() }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-check-circle text-3xl text-green-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">NIS</p>
                    <p class="text-xl font-bold text-gray-900">{{ Auth::user()->student->nis }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-id-card text-3xl text-purple-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <a href="{{ route('siswa.books.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Pinjam Buku</h3>
                    <p class="text-sm text-gray-600">Lihat dan pinjam buku yang tersedia</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-plus-circle text-3xl text-blue-600"></i>
                </div>
            </div>
        </a>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Info Siswa</h3>
                    <p class="text-sm text-gray-600">Kelas: {{ Auth::user()->student->kelas }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-user-graduate text-3xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Active Borrowings -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Buku Sedang Dipinjam</h2>
            </div>
            <div class="p-6">
                @if($myActiveBorrowings->count() > 0)
                    <div class="space-y-4">
                        @foreach($myActiveBorrowings as $borrowing)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ $borrowing->book->title }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">{{ $borrowing->book->author }}</p>
                                        <div class="mt-2 space-y-1">
                                            <p class="text-xs text-gray-500">
                                                <i class="fas fa-calendar-alt mr-1"></i>
                                                Pinjam: {{ $borrowing->borrowed_date->format('d M Y') }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                <i class="fas fa-clock mr-1"></i>
                                                Kembali: {{ $borrowing->due_date->format('d M Y') }}
                                            </p>
                                            @if($borrowing->due_date < now())
                                                <p class="text-xs text-red-600 font-semibold">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                    TERLAMBAT!
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <form action="{{ route('siswa.books.return', $borrowing->id) }}" method="POST" class="ml-4">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition">
                                            <i class="fas fa-undo mr-1"></i>
                                            Kembalikan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Anda tidak memiliki buku yang dipinjam</p>
                        <a href="{{ route('siswa.books.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                            <i class="fas fa-plus mr-2"></i>
                            Pinjam Buku
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- History -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Riwayat Peminjaman</h2>
            </div>
            <div class="p-6">
                @if($myHistory->count() > 0)
                    <div class="space-y-3">
                        @foreach($myHistory as $borrowing)
                            <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 text-sm">{{ $borrowing->book->title }}</h4>
                                        <p class="text-xs text-gray-600 mt-1">{{ $borrowing->book->author }}</p>
                                        <p class="text-xs text-gray-500 mt-2">
                                            Dikembalikan: {{ $borrowing->returned_date->format('d M Y') }}
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Selesai
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($myHistory->count() >= 5)
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat Semua Riwayat
                                <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada riwayat peminjaman</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
