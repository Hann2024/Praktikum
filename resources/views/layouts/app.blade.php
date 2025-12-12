<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Raehan Aldiansyah | @yield('title')</title>
    {{-- Memuat CSS dan JS dari Vite (Tailwind CSS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Tambahkan font modern & bersih, misalnya Poppins dari Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e0e7ee 100%); 
            color: #334155ff; 
        }
        .header-gradient {
            background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);
        }
        .text-gradient {
            background: linear-gradient(90deg, #6366f1, #a855f7);
            -webkit-text-fill-color: transparent;
        }
        .nav-item-colorful {
            position: relative;
            color: #ffffff; 
            transition: all 0.3s ease-in-out;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 500;
        }
        .nav-item-colorful:hover {
            background-color: rgba(255, 255, 255, 0.2); 
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.4);
        }
        .nav-item-colorful.active {
            background-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
            font-weight: 700;
        }
    </style>
</head>

<body>
{{-- HEADER (Navigasi Warna-warni dengan Gradient) --}}
    <header class="header-gradient sticky top-0 z-50">
        <nav class="flex justify-between items-center max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            {{-- Logo dengan Gambar (menggantikan Text Gradient) --}}
            <div class="transition duration-500 hover:scale-110">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img 
                        src="img/naruto.jpg"
                        alt="Logo Raehan Dev" 
                        class="h-8 w-auto filter drop-shadow-lg" 
                    >
                    {{-- Tambahkan kembali teks Raehan.dev untuk branding, tapi lebih kecil --}}
                    <span class="text-xl font-bold text-white">My Portofolio</span> 
                </a>
            </div>
            
            {{-- Navigasi Items --}}
            <div class="flex space-x-4">
                <a href="{{ route('home') }}" class="nav-item-colorful {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-item-colorful {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('contact') }}" class="nav-item-colorful {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </div>
        </nav>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="py-16 min-h-screen max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @yield('content') 
    </main>

    {{-- FOOTER (Modern & Elegant) --}}
    <footer class="bg-gradient-to-r from-indigo-500 to-purple-600 p-8 text-white text-center shadow-inner-lg mt-16">
        <p class="text-lg font-medium">
            &copy; 2025 Raehan Aldiansyah - Hak Cipta Dilindungi
        </p>
        <p class="text-sm mt-2 opacity-80">
            Dibuat dengan ❤️ untuk Praktikum Laravel.
        </p>
    </footer>
    
    <script>
    </script>

</body>
</html>