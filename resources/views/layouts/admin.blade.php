<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin Central</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --concert-primary: #ff007a;
            --concert-secondary: #7a00ff;
            --concert-dark: #09090b;
        }
        [x-cloak] { display: none !important; }
        body { 
            background-color: var(--concert-dark); 
            color: #ffffff;
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        .sidebar { background-color: #111114; border-right: 1px solid rgba(255, 255, 255, 0.05); }
        .nav-link { 
            position: relative;
            transition: all 0.3s;
        }
        .nav-link.active { 
            color: white;
            background: rgba(255, 255, 255, 0.03);
        }
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 4px;
            background: linear-gradient(to bottom, var(--concert-primary), var(--concert-secondary));
            border-radius: 0 4px 4px 0;
        }
        .gradient-text {
            background: linear-gradient(to right, var(--concert-primary), var(--concert-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glass {
            background: rgba(24, 24, 27, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true }">
        <!-- Sidebar -->
        <aside class="sidebar w-72 flex-shrink-0 flex flex-col transition-all duration-500 ease-in-out" :class="{ '-ml-72': !sidebarOpen }">
            <div class="p-8 flex items-center gap-3 mb-6">
                <div class="w-8 h-8 bg-gradient-to-tr from-[#ff007a] to-[#7a00ff] rounded flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" /></svg>
                </div>
                <span class="text-2xl font-black tracking-tighter text-white uppercase italic">CONCERT<span class="gradient-text">IX</span></span>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                <div class="px-4 mb-4">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">Management</p>
                </div>
                
                <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center px-4 py-3.5 text-sm font-bold text-gray-400 rounded-2xl hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.concerts.index') }}" class="nav-link flex items-center px-4 py-3.5 text-sm font-bold text-gray-400 rounded-2xl hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.concerts.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    Venue & Events
                </a>
                
                <a href="{{ route('admin.schedules.index') }}" class="nav-link flex items-center px-4 py-3.5 text-sm font-bold text-gray-400 rounded-2xl hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Experience Schedules
                </a>
                
                <div class="pt-8 px-4 mb-4">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em]">Operational</p>
                </div>
                
                <a href="{{ route('admin.transaksi') }}" class="nav-link flex items-center px-4 py-3.5 text-sm font-bold text-gray-400 rounded-2xl hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.transaksi') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Bookings & Revenue
                </a>
                
                <a href="{{ route('admin.users') }}" class="nav-link flex items-center px-4 py-3.5 text-sm font-bold text-gray-400 rounded-2xl hover:bg-white/5 hover:text-white {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 01-12 0v1zm0 0h6v-1a6 6 0 01-12 0v1zm0 0h6v-1a6 6 0 01-12 0v1z"></path></svg>
                    Community Base
                </a>
            </nav>
            
            <div class="p-8">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-6 py-4 rounded-2xl bg-white/5 text-gray-400 text-sm font-bold hover:bg-red-500/10 hover:text-red-500 transition-all w-full border border-white/5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 bg-[var(--concert-dark)]">
            <header class="h-24 flex items-center justify-between px-12 border-b border-white/5 backdrop-blur-xl sticky top-0 z-30">
                <button @click="sidebarOpen = !sidebarOpen" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <span class="block text-sm font-black text-white leading-none mb-1">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] font-black text-[#ff007a] uppercase tracking-widest leading-none">Administrator</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#ff007a] to-[#7a00ff] p-[1px]">
                        <div class="w-full h-full rounded-2xl bg-[#111114] flex items-center justify-center font-black text-lg text-white">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-12 custom-scrollbar">
                @if (session('success'))
                    <div class="mb-8 p-6 rounded-[2rem] bg-green-500/10 border border-green-500/20 text-green-400 flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-500">
                        <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="font-bold text-sm">{{ session('success') }}</span>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="mb-8 p-6 rounded-[2rem] bg-red-500/10 border border-red-500/20 text-red-400 flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-500">
                        <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <span class="font-bold text-sm">{{ session('error') }}</span>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
