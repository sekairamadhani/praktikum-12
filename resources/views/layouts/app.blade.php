<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="font-sans antialiased" style="background-color: #f4f8fc;">
        <div class="min-h-screen" style="background-color: #f4f8fc;">
            <!-- Navbar Nuansa Biru Soft & Putih -->
            <nav style="background-color: #e6f0fa; border-bottom: 1px solid #cfe0f5; box-shadow: 0 1px 3px rgba(30, 64, 175, 0.06);">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div style="display: flex; justify-content: space-between; align-items: center; height: 64px;">
                        
                        <!-- Kiri: Brand & Menu Navigasi -->
                        <div style="display: flex; align-items: center; gap: 32px;">
                            <a href="{{ route('dashboard') }}" style="font-size: 18px; font-weight: 700; color: #1e40af; text-decoration: none; letter-spacing: 0.3px;">
                                E-Commerce
                            </a>
                            
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <a href="{{ route('dashboard') }}" style="font-size: 14px; font-weight: 500; color: #3b5998; text-decoration: none;">
                                    Dashboard
                                </a>
                                <a href="{{ route('categories.index') }}" style="font-size: 14px; font-weight: 500; color: #3b5998; text-decoration: none;">
                                    Kategori
                                </a>
                                <a href="{{ route('products.index') }}" style="font-size: 14px; font-weight: 500; color: #3b5998; text-decoration: none;">
                                    Produk
                                </a>
                            </div>
                        </div>

                        <!-- Kanan: Nama Pengguna & Tombol Logout -->
                        <div style="display: flex; align-items: center; gap: 16px;">
                            @auth
                                <span style="font-size: 14px; font-weight: 500; color: #1e3a8a; background-color: #ffffff; border: 1px solid #cfe0f5; padding: 6px 14px; border-radius: 9999px;">
                                    Halo, {{ Auth::user()->name }}
                                </span>

                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="font-size: 14px; font-weight: 600; color: #1d4ed8; background-color: #dbeafe; border: 1px solid #bfdbfe; padding: 6px 16px; border-radius: 8px; cursor: pointer;">
                                        Logout
                                    </button>
                                </form>
                            @endauth
                        </div>

                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            @isset($header)
                <header style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8" style="color: #1e293b;">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="container py-4">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>
        </div>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>