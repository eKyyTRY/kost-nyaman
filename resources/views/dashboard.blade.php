<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">
                {{ __('Dashboard Overview') }}
            </h2>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200/60">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Aktif
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50/50 min-h-[calc(100vh-4rem)]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- WELCOME BANNER --}}
            <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-8 md:p-10 text-white shadow-xl shadow-slate-900/10">
                <!-- Background Mesh Gradient & Glow Orbs -->
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-gradient-to-br from-amber-500/30 to-orange-500/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-amber-400/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-[radial-gradient(#amber-500_1px,transparent_1px)] [background-size:20px_20px] opacity-10"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-wider mb-3">
                            Pengelola Kost
                        </span>
                        <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white">
                            Selamat Datang, {{ auth()->user()->name }}! 👋
                        </h1>
                        <p class="text-slate-400 text-sm md:text-base mt-2 font-normal flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <a href="/admin" class="self-start md:self-auto inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-slate-950 font-bold text-sm shadow-lg shadow-amber-500/20 hover:scale-105 active:scale-95 transition-all duration-300">
                        Masuk Control Panel
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>

            {{-- QUICK ACTIONS GRID --}}
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-widest text-slate-400 mb-4 px-1">Navigasi Cepat</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Admin Panel Link -->
                    <a href="/admin" class="group relative bg-white rounded-3xl border border-slate-200/80 p-7 hover:border-amber-400/50 hover:shadow-2xl hover:shadow-amber-500/10 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-amber-50 border border-amber-200/60 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 text-amber-600 shadow-sm">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors">Buka Admin Panel</h3>
                            <p class="text-sm text-slate-500 mt-2 leading-relaxed">Kelola data kamar, penghuni, transaksi pembayaran, dan laporan keuangan.</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-1 text-xs font-bold text-amber-600 group-hover:translate-x-1 transition-transform">
                            <span>Akses Panel</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>

                    <!-- Landing Page Link -->
                    <a href="/" class="group relative bg-white rounded-3xl border border-slate-200/80 p-7 hover:border-blue-400/50 hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-200/60 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 text-blue-600 shadow-sm">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Lihat Landing Page</h3>
                            <p class="text-sm text-slate-500 mt-2 leading-relaxed">Pratinjau tampilan katalog kamar publik yang dilihat oleh calon penyewa.</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-1 text-xs font-bold text-blue-600 group-hover:translate-x-1 transition-transform">
                            <span>Buka Website Publik</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </div>
                    </a>

                    <!-- Logout Button Form -->
                    <form method="POST" action="{{ route('logout') }}" class="h-full">
                        @csrf
                        <button type="submit" class="w-full h-full text-left group relative bg-white rounded-3xl border border-slate-200/80 p-7 hover:border-rose-400/50 hover:shadow-2xl hover:shadow-rose-500/10 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <div class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200/60 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-rose-600 group-hover:text-white transition-all duration-300 text-rose-600 shadow-sm">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-rose-600 transition-colors">Keluar Sistem</h3>
                                <p class="text-sm text-slate-500 mt-2 leading-relaxed">Akhiri sesi login Anda saat ini secara aman untuk menjaga keamanan akun.</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-1 text-xs font-bold text-rose-600 group-hover:translate-x-1 transition-transform">
                                <span>Proses Logout</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </div>
                        </button>
                    </form>

                </div>
            </div>

            {{-- INFO & TIPS CARD --}}
            <div class="bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent rounded-3xl border border-amber-200/60 p-7 sm:p-8 flex flex-col md:flex-row gap-6 items-start md:items-center justify-between">
                <div class="flex gap-4 items-start">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-slate-950 flex-shrink-0 flex items-center justify-center font-black text-xl shadow-md shadow-amber-500/20">
                        💡
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">Petunjuk Akses Sistem</h4>
                        <p class="text-slate-600 text-sm mt-1 leading-relaxed max-w-2xl">
                            Seluruh fungsionalitas utama seperti mencatat penyewa baru, memperbarui ketersediaan kamar, dan memantau status pembayaran bulanan dikelola langsung melalui <span class="font-bold text-amber-600">Admin Panel</span>.
                        </p>
                    </div>
                </div>
                <a href="/admin" class="flex-shrink-0 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-amber-500 hover:text-slate-950 text-white font-bold text-xs transition-all duration-300">
                    Buka Panel Sekarang
                </a>
            </div>

        </div>
    </div>
</x-app-layout>