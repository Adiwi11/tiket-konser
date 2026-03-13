<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel Concert') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --concert-primary: #ff007a;
                --concert-secondary: #7a00ff;
                --concert-accent: #00f2ff;
                --concert-dark: #09090b;
                --concert-card: #18181b;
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
        </style>
    </head>
    <body class="font-sans antialiased text-white">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass shadow-xl border-b border-white/10">
                    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                        Profil Pengguna
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-12">
                {{ $slot }}
            </main>

            <footer class="py-12 border-t border-white/5 bg-black/50 backdrop-blur-sm">
                <div class="max-w-7xl mx-auto px-4 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} ConcertIX. Hak cipta dilindungi undang-undang.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
