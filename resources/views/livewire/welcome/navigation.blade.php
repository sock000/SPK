<div class="absolute top-0 left-0 w-full z-50">
    <nav
        class="bg-white border-b border-slate-100 px-6 md:px-12 py-6 flex items-center justify-between shadow-sm transition-all duration-300">
        <!-- Brand/Logo Area -->
        <a href="/" class="flex items-center space-x-6 group">
            <div class="flex flex-col leading-none text-center">
                <span class="text-slate-900 font-black tracking-tighter text-2xl md:text-3xl">
                    SISTEM PENUNJANG KEPUTUSAN</span>
                <span class="text-blue-600 font-bold text-xs md:text-base tracking-[0.3em] uppercase mt-1">SMK NEGERI 2
                    CIKARANG BARAT</span>
            </div>
        </a>

        <!-- Links Area -->
        <div class="flex items-center space-x-8">
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? url('/dashboard') : url('/home') }}"
                    class="px-8 py-4 bg-blue-900 text-white text-sm font-black tracking-widest rounded-2xl hover:bg-slate-800 transition-all shadow-xl uppercase"
                    wire:navigate>
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="px-10 py-5 border-2 border-slate-200 text-slate-900 text-sm font-black tracking-widest rounded-full transition-all hover:bg-slate-200 hover:border-slate-200 transform hover:-translate-y-1 active:scale-95 uppercase"
                    wire:navigate>
                    Masuk
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="px-10 py-5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black tracking-widest rounded-full transition-all shadow-lg shadow-blue-900/20 transform hover:-translate-y-1 active:scale-95 uppercase"
                        wire:navigate>
                        Daftar
                    </a>
                @endif
            @endauth
        </div>
    </nav>
</div>