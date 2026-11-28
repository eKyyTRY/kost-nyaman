<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('kost.name') }} — Dashboard Pengelolaan Kost</title>
    <meta name="description" content="Satu dashboard untuk pemilik kost: kamar, kontrak sewa, tagihan, keluhan, dan laba bersih. Tanpa buku catatan, tanpa spreadsheet.">
    <x-favicon />
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-cream font-sans text-ink antialiased selection:bg-accent selection:text-white">

    @php
        $loginUrl = filament()->getLoginUrl();
        $registerUrl = filament()->getRegistrationUrl();
    @endphp

    {{-- NAVBAR --}}
    <div class="sticky top-0 z-50 px-4 pt-4">
        <nav class="mx-auto flex max-w-6xl items-center justify-between rounded-full border border-line bg-white/90 px-4 py-3 shadow-card backdrop-blur-xl sm:px-6">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9M9.5 19v-5h5v5"/>
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight">{{ config('kost.name') }}<span class="text-accent">.</span></span>
            </a>

            <div class="hidden items-center gap-8 text-[13px] font-semibold text-muted md:flex">
                <a href="#fitur" class="transition hover:text-ink">Fitur</a>
                <a href="#ai" class="transition hover:text-ink">Asisten AI</a>
                <a href="#untuk-siapa" class="transition hover:text-ink">Untuk Siapa</a>
                <a href="#alur" class="transition hover:text-ink">Cara Kerja</a>
                <a href="#faq" class="transition hover:text-ink">FAQ</a>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ $loginUrl }}" class="hidden rounded-full px-4 py-2.5 text-[13px] font-bold text-muted transition hover:text-ink sm:inline-flex">
                    Masuk
                </a>
                <a href="{{ $registerUrl }}" class="inline-flex items-center gap-2 rounded-full bg-ink px-5 py-2.5 text-[13px] font-bold text-white transition hover:bg-accent">
                    Daftar gratis
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14m-5-5 5 5-5 5"/>
                    </svg>
                </a>
            </div>
        </nav>
    </div>

    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-accent/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-40 h-72 w-72 rounded-full bg-amber-200/40 blur-3xl"></div>

        <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 pb-16 pt-14 lg:grid-cols-[1.05fr_0.95fr] lg:pt-24">
            <div class="relative z-10 max-w-xl">
                <p class="flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-muted">
                    <span class="h-2 w-2 rounded-full bg-accent"></span>
                    Untuk pemilik &amp; pengelola kost
                </p>

                <h1 class="mt-5 text-[44px] font-extrabold leading-[1.02] tracking-[-0.04em] sm:text-6xl lg:text-[76px]">
                    Kost rapi.<br>
                    <span class="text-accent">Tanpa buku catatan.</span>
                </h1>

                <p class="mt-6 max-w-lg text-base leading-relaxed text-muted sm:text-lg">
                    Satu dashboard untuk kamar, kontrak sewa, tagihan, keluhan, dan laba. Berhenti merekap manual di buku atau spreadsheet.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $registerUrl }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-accent px-7 py-4 text-sm font-bold text-white shadow-lg shadow-accent/25 transition hover:-translate-y-0.5 hover:shadow-xl">
                        Daftar gratis
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14m-5-5 5 5-5 5"/>
                        </svg>
                    </a>
                    <a href="{{ $loginUrl }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-line bg-white px-7 py-4 text-sm font-bold text-ink transition hover:border-ink">
                        Sudah punya akun
                    </a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-line pt-6">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-widest text-muted">Dashboard</dt>
                        <dd class="mt-1 text-2xl font-extrabold tracking-tight">1</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-widest text-muted">Data milik</dt>
                        <dd class="mt-1 text-2xl font-extrabold tracking-tight">100%</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-widest text-muted">Komisi</dt>
                        <dd class="mt-1 text-2xl font-extrabold tracking-tight">0%</dd>
                    </div>
                </dl>
            </div>

            {{-- HERO VISUAL --}}
            <div class="relative mx-auto w-full max-w-[540px]">
                <div class="absolute inset-8 rounded-full bg-accent/10 blur-3xl"></div>

                <svg viewBox="0 0 520 520" class="relative w-full drop-shadow-[0_30px_60px_rgba(17,17,17,0.12)]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <ellipse cx="260" cy="432" rx="185" ry="38" fill="#E9E3D6" opacity="0.65"/>

                    <polygon points="130,175 260,240 260,420 130,355" fill="#F1ECE2"/>
                    <polygon points="260,240 390,175 390,355 260,420" fill="#E4DCCB"/>
                    <polygon points="260,110 390,175 260,240 130,175" fill="#FFFFFF"/>

                    <g transform="matrix(130 65 0 180 130 175)">
                        <rect x="0.12" y="0.12" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.44" y="0.12" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.12" y="0.45" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.44" y="0.45" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.68" y="0.52" width="0.20" height="0.48" fill="#FF5A1F"/>
                    </g>

                    <g transform="matrix(130 -65 0 180 260 240)">
                        <rect x="0.12" y="0.12" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.44" y="0.12" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.12" y="0.45" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.44" y="0.45" width="0.22" height="0.22" fill="#FFFFFF" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.70" y="0" width="0.07" height="1" fill="#FF5A1F" opacity="0.9"/>
                    </g>

                    <g transform="matrix(130 65 -130 65 260 110)">
                        <rect x="0.18" y="0.18" width="0.22" height="0.22" fill="#F7F3EA" stroke="#111111" stroke-opacity="0.08" stroke-width="0.012"/>
                        <rect x="0.55" y="0.30" width="0.16" height="0.16" fill="#FF5A1F" opacity="0.85"/>
                    </g>

                    <polygon points="260,110 390,175 260,240 130,175" stroke="#111111" stroke-opacity="0.07" stroke-width="2"/>
                    <path d="M130 175V355M260 240V420M390 175V355" stroke="#111111" stroke-opacity="0.06" stroke-width="2"/>
                </svg>

                <div class="absolute -left-2 top-8 hidden animate-float rounded-2xl border border-line bg-white/95 px-4 py-3 shadow-soft backdrop-blur sm:block">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-muted">Okupansi</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-tight">92%</p>
                    <div class="mt-2 h-1.5 w-28 rounded-full bg-line">
                        <div class="h-1.5 w-[92%] rounded-full bg-accent"></div>
                    </div>
                </div>

                <div class="absolute -right-2 bottom-16 animate-float-slow rounded-2xl border border-line bg-white/95 px-4 py-3 shadow-soft backdrop-blur">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-muted">Laba bersih</p>
                    <p class="mt-1 text-xl font-extrabold tracking-tight">Rp 8,4 jt</p>
                    <p class="mt-0.5 text-[10px] font-bold text-emerald-600">+12% bulan ini</p>
                </div>

                <div class="absolute right-6 top-2 hidden items-center gap-2 rounded-full border border-line bg-white/95 px-3 py-2 text-[10px] font-bold text-ink shadow-card backdrop-blur sm:flex">
                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-500 text-white">
                        <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 13 4 4L19 7"/>
                        </svg>
                    </span>
                    Tagihan terkirim
                </div>

                <div class="absolute bottom-6 left-6 flex h-12 w-12 items-center justify-center rounded-2xl bg-ink text-white shadow-soft">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a4 4 0 1 0-3.5 3.97L7 15.5V18h2.5l.5-2h2l.5-2h2l.5-2.03A4 4 0 0 0 15 7Z"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="scroll-mt-28 px-6 py-20">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">Fitur</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Semua urusan kost, satu tempat.</h2>
                <p class="mt-3 text-muted">Bukan marketplace. Ini alat kerja untuk Anda yang mengelola kost setiap hari.</p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 20V8l8-4 8 4v12M8 20v-6h8v6M9 10h.01M15 10h.01"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Kamar &amp; okupansi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Status tiap kamar terlihat langsung: kosong, terisi, booking, atau sedang diperbaiki.</p>
                </article>

                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 4h8a2 2 0 0 1 2 2v14l-6-3-6 3V6a2 2 0 0 1 2-2Zm2 5h4m-4 4h4"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Kontrak sewa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Masa sewa, deposit, dan riwayat penghuni tersimpan rapi per kamar — bukan di kepala Anda.</p>
                </article>

                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12a1 1 0 0 1 1 1v16l-3-2-3 2-3-2-3 2V4a1 1 0 0 1 1-1ZM9 8h6M9 12h6M9 16h3"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Tagihan &amp; piutang</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Nomor invoice, jatuh tempo, dan status lunas. Total uang yang belum masuk langsung kelihatan.</p>
                </article>

                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15v-3m4 3V8m4 7v-5"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Laba bersih</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Pemasukan dikurangi pengeluaran operasional, dihitung otomatis per bulan dan per properti.</p>
                </article>

                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm5 12 4 4"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Keluhan &amp; perbaikan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Keluhan penghuni dicatat, diubah jadi pekerjaan perbaikan, lengkap dengan biaya dan vendornya.</p>
                </article>

                <article class="rounded-[28px] border border-line bg-white p-7 shadow-card transition hover:-translate-y-1 hover:shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm10.5 9v-1a4 4 0 0 0-3-3.87M15.5 4.13a3 3 0 0 1 0 5.74"/>
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-extrabold tracking-tight">Akses staf</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Beri akses pengelola hanya ke properti tertentu. Menu laba dan keuangan tetap terkunci untuk pemilik.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- ASISTEN AI --}}
    <section id="ai" class="scroll-mt-28 px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid items-center gap-12 lg:grid-cols-[0.95fr_1.05fr]">
                <div class="max-w-lg">
                    <p class="flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">
                        <span class="h-2 w-2 rounded-full bg-accent"></span>
                        Asisten AI
                    </p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Tanya datanya, bukan cari di buku.</h2>
                    <p class="mt-3 text-muted">Asisten Kost membaca ringkasan properti Anda lalu menjawab dengan bahasa sehari-hari. Tidak perlu buka satu-satu menu laporan.</p>

                    <div class="mt-8 space-y-5">
                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M8 10h8M8 14h5M21 12a8 8 0 0 1-8 8H8l-5 3 1.5-4.5A8 8 0 1 1 21 12Z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold tracking-tight">Jawaban dari data asli</h3>
                                <p class="mt-1 text-sm leading-relaxed text-muted">Okupansi, piutang, pemasukan, sampai laba bulan ini — diambil langsung dari database kost Anda.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 3 4 6.5v5c0 4.5 3.2 8.2 8 9.5 4.8-1.3 8-5 8-9.5v-5L12 3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="m9 12 2 2 4-4"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold tracking-tight">Hanya properti Anda</h3>
                                <p class="mt-1 text-sm leading-relaxed text-muted">Konteks yang dikirim ke model AI dibatasi ke properti milik akun yang sedang masuk. Data pemilik lain tidak pernah ikut.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-accent-soft text-accent">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13 3 4 14h6l-1 7 9-11h-6l1-7Z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold tracking-tight">Nempel di semua halaman</h3>
                                <p class="mt-1 text-sm leading-relaxed text-muted">Tombol chat mengambang di dashboard. Tanya sambil lihat data, tanpa pindah tab.</p>
                            </div>
                        </div>
                    </div>

                    <p class="mt-8 inline-flex items-center gap-2 rounded-full border border-line bg-white px-4 py-2 text-[11px] font-bold text-muted">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Ditenagai Groq &middot; model gpt-oss-120b
                    </p>
                </div>

                {{-- MOCKUP CHAT --}}
                <div class="relative">
                    <div class="pointer-events-none absolute -inset-4 rounded-[40px] bg-accent/5"></div>

                    <div class="relative overflow-hidden rounded-[30px] border border-line bg-white shadow-soft">
                        <div class="flex items-center gap-3 border-b border-line bg-ink px-5 py-4 text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-accent text-[11px] font-extrabold text-white">AI</span>
                            <div class="flex-1">
                                <p class="text-sm font-extrabold tracking-tight">Asisten Kost</p>
                                <p class="flex items-center gap-1.5 text-[10px] font-semibold text-white/60">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Online &middot; Asisten AI
                                </p>
                            </div>
                            <span class="rounded-full bg-white/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider">Beta</span>
                        </div>

                        <div class="space-y-3 bg-cream/60 px-5 py-6">
                            <div class="ml-auto w-fit max-w-[85%] rounded-2xl rounded-br-md bg-ink px-4 py-3 text-[12px] leading-relaxed text-white">
                                Berapa piutang saya bulan ini?
                            </div>
                            <div class="w-fit max-w-[88%] rounded-2xl rounded-bl-md border border-line bg-white px-4 py-3 text-[12px] leading-relaxed text-ink shadow-card">
                                Ada <span class="font-bold">2 tagihan</span> belum lunas senilai <span class="font-bold">Rp 2.400.000</span>. Keduanya jatuh tempo minggu ini.
                            </div>
                            <div class="ml-auto w-fit max-w-[85%] rounded-2xl rounded-br-md bg-ink px-4 py-3 text-[12px] leading-relaxed text-white">
                                Kamar mana yang masih kosong?
                            </div>
                            <div class="w-fit max-w-[88%] rounded-2xl rounded-bl-md border border-line bg-white px-4 py-3 text-[12px] leading-relaxed text-ink shadow-card">
                                <span class="font-bold">3 dari 12 kamar</span> kosong: A-03, B-01, B-04. Okupansi bulan ini 75%.
                            </div>
                        </div>

                        <div class="flex items-center gap-2 border-t border-line px-4 py-3">
                            <span class="flex-1 rounded-full bg-cream px-4 py-2.5 text-[11px] text-muted">Tanya soal kost Anda&hellip;</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-accent text-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 12 20 4l-6 16-3-6-7-2Z"/>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="absolute -bottom-12 left-6 hidden items-center gap-2 rounded-2xl border border-line bg-white px-4 py-2.5 shadow-soft sm:flex">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m5 13 4 4L19 7"/>
                            </svg>
                        </span>
                        <span class="text-[11px] font-bold">Konteks dibatasi per properti</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- UNTUK SIAPA --}}
    <section id="untuk-siapa" class="scroll-mt-28 px-6 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">Untuk siapa</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Dibuat untuk yang pegang kendali.</h2>
                <p class="mt-3 text-muted">Skalanya bisa satu kost atau beberapa cabang — cara kerjanya tetap sama.</p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <div class="rounded-[28px] border border-line bg-white p-7 shadow-card">
                    <span class="inline-flex rounded-full bg-accent-soft px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-accent">Pemilik satu kost</span>
                    <h3 class="mt-5 text-xl font-extrabold tracking-tight">Berhenti lembur rekap</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Cukup buka satu halaman untuk tahu siapa belum bayar dan berapa sisa uang bulan ini.</p>
                </div>

                <div class="rounded-[28px] border border-ink bg-ink p-7 text-white shadow-soft">
                    <span class="inline-flex rounded-full bg-accent px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-ink">Pemilik multi cabang</span>
                    <h3 class="mt-5 text-xl font-extrabold tracking-tight">Satu pandangan, semua lokasi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">Pisahkan kamar, pengeluaran, dan laporan per properti tanpa bikin file baru tiap cabang.</p>
                </div>

                <div class="rounded-[28px] border border-line bg-white p-7 shadow-card">
                    <span class="inline-flex rounded-full bg-accent-soft px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-accent">Pengelola / staf</span>
                    <h3 class="mt-5 text-xl font-extrabold tracking-tight">Kerja tanpa lihat laba</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">Staf mencatat pembayaran dan keluhan, tapi angka keuntungan tetap hanya untuk pemilik.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section id="alur" class="scroll-mt-28 px-4 py-10">
        <div class="mx-auto max-w-6xl rounded-[36px] bg-ink px-6 py-16 text-white sm:px-12">
            <div class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">Cara kerja</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Mulai dalam tiga langkah.</h2>
                <p class="mt-3 text-white/60">Tanpa training panjang. Daftar, isi data kost, langsung pakai.</p>
            </div>

            <div class="mt-12 grid gap-8 md:grid-cols-3">
                <div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-extrabold text-ink">1</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight">Buat akun pemilik</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">Daftar dengan email, isi nama kost, dan akun Anda langsung siap dipakai.</p>
                </div>
                <div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-extrabold text-ink">2</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight">Isi kamar &amp; penghuni</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">Tambahkan nomor kamar, harga sewa, lalu buat kontrak untuk penghuni yang masuk.</p>
                </div>
                <div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-sm font-extrabold text-ink">3</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight">Catat &amp; pantau</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">Tandai pembayaran, catat pengeluaran, dan lihat laba bersih terkumpul otomatis.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONI PEMILIK --}}
    <section class="px-6 py-20">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">Kata pemilik kost</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Yang akhirnya bisa tidur tenang.</h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <figure class="rounded-[28px] border border-line bg-white p-7 shadow-card">
                    <blockquote class="text-sm leading-relaxed text-muted">"Dulu semua tagihan saya catat di buku. Sekarang tinggal buka dashboard, langsung tahu siapa yang nunggak."</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-soft text-sm font-extrabold text-accent">A</span>
                        <span>
                            <span class="block text-sm font-bold">Pemilik kost 12 kamar</span>
                            <span class="block text-xs text-muted">Bandung</span>
                        </span>
                    </figcaption>
                </figure>

                <figure class="rounded-[28px] border border-line bg-white p-7 shadow-card">
                    <blockquote class="text-sm leading-relaxed text-muted">"Punya dua lokasi kost dan sebelumnya laporannya campur. Sekarang per properti, jadi jelas mana yang untung."</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-soft text-sm font-extrabold text-accent">B</span>
                        <span>
                            <span class="block text-sm font-bold">Pemilik 2 cabang</span>
                            <span class="block text-xs text-muted">Yogyakarta</span>
                        </span>
                    </figcaption>
                </figure>

                <figure class="rounded-[28px] border border-line bg-white p-7 shadow-card">
                    <blockquote class="text-sm leading-relaxed text-muted">"Saya serahkan pencatatan harian ke pengelola. Laba tetap saya yang lihat, jadi tidak ada yang bocor."</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-soft text-sm font-extrabold text-accent">C</span>
                        <span>
                            <span class="block text-sm font-bold">Pemilik kost 20 kamar</span>
                            <span class="block text-xs text-muted">Surabaya</span>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="scroll-mt-28 px-6 pb-20">
        <div class="mx-auto max-w-3xl">
            <div class="text-center">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-accent">FAQ</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Pertanyaan pemilik kost.</h2>
            </div>

            <div class="mt-8 space-y-3">
                <details class="group rounded-2xl border border-line bg-white p-6 shadow-card">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold">
                        Apakah ini marketplace untuk mencari penghuni?
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent transition group-open:rotate-45">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Bukan. Ini alat kerja internal untuk pemilik dan pengelola kost. Tidak ada iklan kamar, tidak ada komisi, dan data tidak dibagikan ke pihak lain.</p>
                </details>

                <details class="group rounded-2xl border border-line bg-white p-6 shadow-card">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold">
                        Bisa dipakai untuk lebih dari satu kost?
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent transition group-open:rotate-45">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Bisa. Setiap properti punya daftar kamar, pengeluaran, dan laporan sendiri, jadi angka antar cabang tidak tercampur.</p>
                </details>

                <details class="group rounded-2xl border border-line bg-white p-6 shadow-card">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold">
                        Apakah pengelola bisa melihat laba?
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent transition group-open:rotate-45">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Tidak. Akun staf hanya bisa mengakses properti yang ditugaskan, dan menu laporan keuangan disembunyikan.</p>
                </details>

                <details class="group rounded-2xl border border-line bg-white p-6 shadow-card">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold">
                        Perlu install aplikasi?
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent transition group-open:rotate-45">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Tidak. Cukup buka lewat browser di laptop maupun HP, lalu masuk dengan akun Anda.</p>
                </details>

                <details class="group rounded-2xl border border-line bg-white p-6 shadow-card">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold">
                        Asisten AI-nya pakai data siapa?
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent transition group-open:rotate-45">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-muted">Hanya ringkasan angka dari properti milik akun Anda — bukan data mentah penghuni. Pertanyaan dan jawaban diproses lewat penyedia model AI, tanpa membawa data properti lain.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="px-4 pb-16">
        <div class="mx-auto max-w-6xl rounded-[36px] bg-accent px-6 py-14 text-center text-white sm:px-12">
            <h2 class="mx-auto max-w-2xl text-3xl font-extrabold tracking-[-0.03em] sm:text-4xl">Siap kelola kost lebih rapi?</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-white/80">Buat akun pemilik, isi data kost Anda, dan mulai pantau semuanya dari satu dashboard.</p>
            <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ $registerUrl }}" class="inline-flex items-center gap-2 rounded-full bg-ink px-7 py-4 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-black">
                    Daftar gratis
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14m-5-5 5 5-5 5"/>
                    </svg>
                </a>
                <a href="{{ $loginUrl }}" class="inline-flex items-center gap-2 rounded-full border border-white/40 px-7 py-4 text-sm font-bold text-white transition hover:bg-white/10">
                    Masuk
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-ink px-6 py-14 text-white/60">
        <div class="mx-auto grid max-w-6xl gap-10 md:grid-cols-3">
            <div>
                <span class="text-lg font-extrabold text-white">{{ config('kost.name') }}<span class="text-accent">.</span></span>
                <p class="mt-3 max-w-xs text-xs leading-relaxed">Dashboard pengelolaan kost untuk pemilik yang ingin rapi tanpa ribet.</p>
            </div>
            <div>
                <h4 class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-white">Kontak</h4>
                <p class="mt-3 text-xs leading-relaxed">{{ config('kost.address') }}</p>
                <p class="mt-1 text-xs">WhatsApp: +{{ config('kost.whatsapp') }}</p>
            </div>
            <div>
                <h4 class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-white">Navigasi</h4>
                <div class="mt-3 flex flex-col gap-2 text-xs">
                    <a href="#fitur" class="transition hover:text-white">Fitur</a>
                    <a href="#ai" class="transition hover:text-white">Asisten AI</a>
                    <a href="#untuk-siapa" class="transition hover:text-white">Untuk siapa</a>
                    <a href="{{ $loginUrl }}" class="transition hover:text-white">Masuk dashboard</a>
                    <a href="{{ $registerUrl }}" class="transition hover:text-white">Daftar akun pemilik</a>
                </div>
            </div>
        </div>
        <div class="mx-auto mt-10 max-w-6xl border-t border-white/10 pt-6 text-center text-[11px]">
            &copy; {{ date('Y') }} {{ config('kost.name') }}. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>
