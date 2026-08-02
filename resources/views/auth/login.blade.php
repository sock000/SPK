<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden">
        {{-- Hero Background --}}
        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[5000ms] scale-110" 
             style="background-image: url('file:///C:/Users/dikko/.gemini/antigravity/brain/29c00c21-eeca-45e5-a1c0-f4951fc4db65/modern_school_login_bg_1776444053864.png');">
        </div>
        {{-- Deep Gradient Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/90 via-[#1e3a8a]/80 to-slate-900/90 backdrop-blur-[2px]"></div>

        <!-- Back Link -->
        <div class="absolute top-10 left-10 z-20">
            <a href="/" class="flex items-center space-x-2 text-white/60 hover:text-white transition-all font-bold group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Beranda</span>
            </a>
        </div>

        <div class="w-full max-w-[480px] z-10 animate-fade-in-up">
            <div class="bg-white rounded-[40px] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.08)] p-10 md:p-14 border border-white">
                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="inline-flex p-4 bg-blue-50 rounded-3xl mb-6 shadow-sm">
                        <x-application-logo class="w-12 h-12 fill-blue-900" />
                    </div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Selamat Datang</h2>
                    <p class="text-slate-500 font-medium italic text-sm">Sistem Penunjang Keputusan SMKN 2 CIKARANG BARAT</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <x-input-label for="email" value="Alamat Email" class="text-slate-900 font-black text-xs uppercase tracking-widest ml-1" />
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <x-text-input id="email" class="block w-full pl-14 border-slate-100 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl py-4.5 transition-all text-sm font-medium" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between ml-1">
                            <x-input-label for="password" value="Kata Sandi" class="text-slate-900 font-black text-xs uppercase tracking-widest" />
                        </div>
                        <div class="relative group" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <x-text-input id="password" class="block w-full pl-14 pr-12 border-slate-100 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 rounded-2xl py-4.5 transition-all text-sm font-medium" 
                                            ::type="show ? 'text' : 'password'" 
                                            name="password" required autocomplete="current-password" placeholder="••••••••" />
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="w-5 h-5 rounded-lg border-slate-200 text-blue-600 focus:ring-blue-500 transition-all cursor-pointer bg-slate-50" name="remember">
                            <span class="ms-2.5 text-xs text-slate-500 font-bold group-hover:text-slate-900 transition-colors uppercase tracking-tight">Ingat Saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-black text-blue-600 hover:text-blue-700 underline underline-offset-4" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-700 text-white font-black py-5 px-6 rounded-2xl shadow-xl shadow-blue-900/10 hover:bg-blue-800 transform hover:-translate-y-1 active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-3 group uppercase tracking-widest text-sm">
                            <span>Masuk ke Akun</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>

                <!-- Footer Link -->
                <div class="mt-12 text-center">
                    <p class="text-slate-400 text-sm font-medium"> Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-black hover:underline decoration-2 underline-offset-4 ml-1">Daftar Akun</a>
                    </p>
                </div>
            </div>
            
            <p class="mt-10 text-center text-slate-300 text-[10px] font-bold tracking-[0.3em] uppercase">SMK NEGERI 2 CIKARANG BARAT</p>
        </div>
    </div>

    <style>
        @keyframes fade-in-up { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>
</x-guest-layout>
