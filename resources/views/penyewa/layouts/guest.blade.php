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
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ url('/') }}" class="mb-6 inline-flex items-center gap-2 text-lg font-extrabold tracking-tight">
            {{ config('kost.name') }}<span class="text-accent">.</span>
        </a>

        <div class="w-full max-w-md overflow-hidden rounded-3xl border border-line bg-white shadow-card">
            @isset($property)
                <div class="border-b border-line bg-accent-soft px-6 py-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-accent">Portal Penyewa</p>
                    <div class="mt-3 flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent text-lg font-extrabold text-white">
                            {{ strtoupper(substr($property->nama, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <h1 class="truncate text-lg font-extrabold leading-tight">{{ $property->nama }}</h1>
                            @if ($property->alamat || $property->kota)
                                <p class="mt-1 text-xs leading-relaxed text-muted">
                                    {{ $property->alamat }}@if ($property->alamat && $property->kota), @endif{{ $property->kota }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endisset

            <div class="px-6 py-7">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-muted">
            Portal penyewa {{ config('kost.name') }} — hanya untuk penghuni terdaftar.
        </p>
    </div>
</body>
</html>
