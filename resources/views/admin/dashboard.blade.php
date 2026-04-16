@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Admin</h1>
        <p class="text-gray-600 mt-2">Selamat datang di Sistem Perpustakaan</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Total Buku</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalBooks }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-book text-3xl text-blue-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Total Siswa</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-users text-3xl text-green-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Peminjaman Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $activeBorrowings }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-hand-holding text-3xl text-yellow-500"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-600">Peminjaman Terlambat</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $overdueBorrowings }}</p>
                </div>
                <div class="ml-4">
                    <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('admin.books.index') }}" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow text-center">
            <i class="fas fa-plus-circle text-2xl text-blue-600 mb-2"></i>
            <p class="font-medium text-gray-700">Tambah Buku</p>
        </a>
        
        <a href="{{ route('admin.members.index') }}" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow text-center">
            <i class="fas fa-user-plus text-2xl text-green-600 mb-2"></i>
            <p class="font-medium text-gray-700">Tambah Siswa</p>
        </a>
        
        <a href="{{ route('admin.borrowings.index') }}" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow text-center">
            <i class="fas fa-exchange-alt text-2xl text-yellow-600 mb-2"></i>
            <p class="font-medium text-gray-700">Transaksi</p>
        </a>
        
        <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow text-center">
            <i class="fas fa-tags text-2xl text-purple-600 mb-2"></i>
            <p class="font-medium text-gray-700">Kategori</p>
        </a>
    </div>

    <!-- Recent Borrowings -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Peminjaman Terbaru</h2>
        </div>
        <div class="p-6">
            @if($recentBorrowings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="pb-3">Siswa</th>
                                <th class="pb-3">Buku</th>
                                <th class="pb-3">Tanggal Pinjam</th>
                                <th class="pb-3">Batas Kembali</th>
                                <th class="pb-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recentBorrowings as $borrowing)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $borrowing->student->nama }}</div>
                                        <div class="text-xs text-gray-500">{{ $borrowing->student->nis }}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $borrowing->book->author }}</div>
                                    </td>
                                    <td class="py-3 text-sm text-gray-500">
                                        {{ $borrowing->borrowed_date->format('d M Y') }}
                                    </td>
                                    <td class="py-3 text-sm text-gray-500">
                                        {{ $borrowing->due_date->format('d M Y') }}
                                    </td>
                                    <td class="py-3">
                                        @if($borrowing->status == 'borrowed')
                                            @if($borrowing->due_date < now())
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Terlambat
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Dipinjam
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">Belum ada peminjaman</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
