<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Penyewa') — {{ config('kost.name') }}</title>
    <x-favicon />
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    @php
        $layoutProperty = ($contract ?? null)?->property
            ?? (isset($contracts) ? $contracts->first()?->property : null);
    @endphp

    <header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-3 px-4 py-4">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent text-sm font-extrabold text-white">
                    {{ strtoupper(substr($layoutProperty?->nama ?? config('kost.name'), 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-extrabold leading-tight">{{ $layoutProperty?->nama ?? 'Portal Penyewa' }}</p>
                    <p class="text-[11px] font-semibold text-muted">Portal Penyewa</p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-xs font-bold leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-muted">Penyewa</p>
                </div>
                <form method="POST" action="{{ route('penyewa.logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-xl border border-line px-3 py-2 text-xs font-bold text-muted transition hover:border-ink hover:text-ink">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav class="mx-auto flex max-w-3xl gap-1 overflow-x-auto px-3 pb-3">
            @php
                $navItems = [
                    ['route' => 'penyewa.dashboard', 'label' => 'Ringkasan'],
                    ['route' => 'penyewa.tagihan', 'label' => 'Tagihan'],
                    ['route' => 'penyewa.keluhan', 'label' => 'Keluhan'],
                    ['route' => 'penyewa.kontrak', 'label' => 'Kontrak'],
                ];
            @endphp
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="shrink-0 rounded-full px-4 py-2 text-[13px] font-bold transition {{ request()->routeIs($item['route']) ? 'bg-ink text-white' : 'text-muted hover:bg-cream hover:text-ink' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-6 pb-16">
        @if (session('status'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-bold">Ada yang perlu diperbaiki:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
