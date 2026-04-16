@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Daftar Buku</h1>
            <p class="text-gray-600 mt-2">Pilih buku yang ingin dipinjam</p>
        </div>
        <a href="{{ route('siswa.dashboard') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Buku</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" id="search" class="pl-10 w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                           placeholder="Cari berdasarkan judul atau pengarang...">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select id="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    <!-- Categories will be populated dynamically -->
                </select>
            </div>
            <div class="flex items-end">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-filter mr-2"></i>
                    Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($books as $book)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow overflow-hidden">
                <!-- Book Cover Placeholder -->
                <div class="h-48 bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                    <i class="fas fa-book text-4xl text-blue-600"></i>
                </div>
                
                <!-- Book Info -->
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-semibold text-gray-900 text-lg flex-1 mr-2">{{ Str::limit($book->title, 30) }}</h3>
                        @if($book->available_stock > 0)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Tersedia
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Tidak Tersedia
                            </span>
                        @endif
                    </div>
                    
                    <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                    
                    @if($book->category)
                        <span class="inline-block px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded mb-2">
                            {{ $book->category->name }}
                        </span>
                    @endif
                    
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-layer-group mr-1"></i>Stok: {{ $book->available_stock }}/{{ $book->stock }}</span>
                        @if($book->publication_year)
                            <span><i class="fas fa-calendar mr-1"></i>{{ $book->publication_year }}</span>
                        @endif
                    </div>
                    
                    @if($book->description)
                        <p class="text-xs text-gray-600 mb-3">{{ Str::limit($book->description, 80) }}</p>
                    @endif
                    
                    <!-- Action Button -->
                    <form action="{{ route('siswa.books.borrow', $book->id) }}" method="POST" class="w-full">
                        @csrf
                        @if($book->available_stock > 0)
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition font-medium">
                                <i class="fas fa-hand-holding mr-2"></i>
                                Pinjam Buku
                            </button>
                        @else
                            <button type="button" disabled class="w-full bg-gray-400 text-white py-2 px-4 rounded-lg cursor-not-allowed font-medium">
                                <i class="fas fa-times-circle mr-2"></i>
                                Tidak Tersedia
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak Ada Buku Tersedia</h3>
                <p class="text-gray-500">Belum ada buku yang tersedia untuk dipinjam saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $books->links() }}
        </div>
    @endif
</div>

<script>
// Search functionality
document.getElementById('search').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const bookCards = document.querySelectorAll('.grid > div');
    
    bookCards.forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        const author = card.querySelector('.text-gray-600').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || author.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>
@endsection
