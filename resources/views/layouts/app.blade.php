<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        {{-- Layout Utama Aplikasi (Dashboard) --}}
        <div 
            x-data="{ sidebarOpen: false }" 
            class="min-h-screen bg-[#cbf1e9] overflow-x-hidden"
        >
            @if(auth()->check() && auth()->user()->role === 'admin')
                {{-- Mengambil komponen bilah sisi (sidebar) --}}
                @include('layouts.partials.sidebar')
            @endif

            <!-- Main Content Area -->
            <div 
                @if(auth()->check() && auth()->user()->role === 'admin')
                :class="sidebarOpen ? 'lg:ml-72' : 'lg:ml-0'" 
                @else
                class="lg:ml-0"
                @endif
                class="flex flex-col min-h-screen transition-all duration-300 ease-in-out"
            >
                <!-- Page Header & Toggle -->
                <header class="bg-[#0f172a]/90 backdrop-blur-md border-b border-white/5 z-10 sticky top-0">
                    <div class="max-w-7xl mx-auto py-4 px-6 sm:px-8 flex items-center">
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <!-- Sidebar Toggle Button -->
                            <button @click.stop="sidebarOpen = !sidebarOpen" 
                                    :class="sidebarOpen ? 'text-[#1e3a8a] bg-blue-50 shadow-inner' : 'text-gray-400 bg-gray-50/50 shadow-sm'"
                                    class="flex p-3 mr-4 rounded-2xl transition-all duration-200">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                        @else
                            <!-- Back to Home Link for Students -->
                            <a href="{{ route('home') }}" 
                               class="flex items-center space-x-2 text-slate-400 hover:text-white bg-slate-800 border border-slate-700/50 p-3 mr-4 rounded-2xl transition-all duration-200 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                <span class="hidden sm:inline font-bold text-xs uppercase tracking-wider pr-1">Kembali</span>
                            </a>
                        @endif
                        
                        <div class="flex-1 flex items-center justify-between gap-8">
                            @if (isset($header))
                                {{ $header }}
                            @else
                                <h2 class="hidden md:block font-bold text-lg text-slate-100 uppercase tracking-widest bg-white/10 px-4 py-1 rounded-lg border border-white/10">Dashboard</h2>
                            @endif

                            <!-- Smooth Centered Looping Title -->
                            <div class="flex-1 flex items-center justify-center h-12 relative">
                                <h1 class="animate-center-loop text-blue-400 font-black tracking-[0.4em] uppercase text-sm md:text-lg opacity-0 drop-shadow-sm">
                                    SMKN 2 CIKARANG BARAT
                                </h1>
                            </div>
                        </div>

                        <style>
                            @keyframes center-loop {
                                0% { transform: translateX(20px); opacity: 0; }
                                20% { transform: translateX(0); opacity: 1; }
                                80% { transform: translateX(0); opacity: 1; }
                                100% { transform: translateX(-20px); opacity: 0; }
                            }
                            .animate-center-loop {
                                animation: center-loop 4s ease-in-out infinite;
                            }
                        </style>
                    </div>
                </header>

                <!-- Content Area -->
                <main class="flex-1 p-6 lg:p-10">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @livewireScripts
    </body>
</html>
