<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Perpustakaan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    @auth
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <i class="fas fa-book-open text-2xl"></i>
                        <h1 class="text-xl font-bold">Sistem Perpustakaan</h1>
                    </div>
                    <div class="flex items-center space-x-6">
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Navigation -->
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-dashboard"></i> Dashboard
                            </a>
                            <a href="{{ route('admin.books.index') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-book"></i> Buku
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-tags"></i> Kategori
                            </a>
                            <a href="{{ route('admin.members.index') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-users"></i> Siswa
                            </a>
                            <a href="{{ route('admin.borrowings.index') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-exchange-alt"></i> Transaksi
                            </a>
                        @else
                            <!-- Siswa Navigation -->
                            <a href="{{ route('siswa.dashboard') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-dashboard"></i> Dashboard
                            </a>
                            <a href="{{ route('siswa.books.index') }}" class="hover:text-blue-200 transition">
                                <i class="fas fa-book"></i> Pinjam Buku
                            </a>
                        @endif
                        
                        <!-- User Menu -->
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-blue-200 transition">
                                <i class="fas fa-user-circle"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 invisible group-hover:visible">
                                <div class="px-4 py-2 text-sm text-gray-700 border-b">
                                    <i class="fas fa-user mr-2"></i>
                                    {{ auth()->user()->role == 'admin' ? 'Admin' : 'Siswa' }}
                                </div>
                                <form action="{{ route('logout') }}" method="POST" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    @else
        <!-- Guest Navigation (Login Page) -->
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <i class="fas fa-book-open text-2xl"></i>
                        <h1 class="text-xl font-bold">Sistem Perpustakaan</h1>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2026 Library Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
