@extends('layouts.app')

@section('title', $student->nama)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.members.index') }}" class="text-blue-600 hover:text-blue-800 mr-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-800">{{ $student->nama }}</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.members.edit', $student) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('admin.members.destroy', $student) }}" method="POST" onsubmit="return confirm('Hapus data siswa ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Siswa</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">NIS</p>
                        <p class="font-medium">{{ $student->nis }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium">{{ $student->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Kelas</p>
                        <p class="font-medium">{{ $student->kelas }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Username</p>
                        <p class="font-medium">{{ $student->user->username ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Peminjaman</h2>
                @if($student->borrowings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pinjam</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kembali</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($student->borrowings as $borrowing)
                                    <tr>
                                        <td class="px-4 py-2 text-sm">{{ $borrowing->book->title }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $borrowing->borrowed_date->format('d M Y') }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $borrowing->returned_date?->format('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            <span class="px-2 py-1 rounded-full text-xs {{ $borrowing->status === 'borrowed' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">Belum ada riwayat peminjaman.</p>
                @endif
            </div>
        </div>

        <div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.borrowings.create') }}" class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        <i class="fas fa-hand-holding"></i> Input Peminjaman
                    </a>
                    <a href="{{ route('admin.borrowings.index') }}" class="w-full block text-center bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                        <i class="fas fa-history"></i> Lihat Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
