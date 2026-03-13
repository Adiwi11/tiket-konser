<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CONCERTIX - @yield('title')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --concert-primary: #ff007a;
            --concert-secondary: #7a00ff;
            --concert-accent: #00f2ff;
            --concert-dark: #09090b;
        }
        body { 
            background-color: var(--concert-dark); 
            color: #ffffff;
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        .glass {
            background: rgba(24, 24, 27, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(to right, var(--concert-primary), var(--concert-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--concert-primary), var(--concert-secondary));
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: scale(1.05);
        }
        .card-hover:hover { 
            transform: translateY(-8px); 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Navbar (Integrated with navigation component) -->
    @include('layouts.navigation')

    <main>
        @if (session('success'))
            <div class="max-w-7xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
                <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-6 py-4 rounded-2xl backdrop-blur-md flex items-center gap-3" role="alert">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-7xl mx-auto mt-6 px-4 sm:px-6 lg:px-8">
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-6 py-4 rounded-2xl backdrop-blur-md flex items-center gap-3" role="alert">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-black border-t border-white/5 pt-20 pb-12 mt-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center gap-2 mb-6">
                <div class="w-8 h-8 bg-gradient-to-tr from-[#ff007a] to-[#7a00ff] rounded flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" /></svg>
                </div>
                <span class="text-3xl font-black tracking-tighter text-white uppercase italic">CONCERT<span class="gradient-text">IX</span></span>
            </div>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Rasakan pengalaman konser musik terbaik bersama ConcertIX. Destinasi utama untuk reservasi tiket konser Anda.</p>
            <div class="flex justify-center gap-6 mb-12">
                <a href="#" class="text-gray-400 hover:text-white transition-colors">Tentang Kami</a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors">Kebijakan Privasi</a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors">Syarat & Ketentuan</a>
            </div>
            <p class="text-gray-600 text-sm">&copy; {{ date('Y') }} ConcertIX. Hak cipta dilindungi undang-undang.</p>
        </div>
    </footer>
</body>
</html>
</body>
</html>
