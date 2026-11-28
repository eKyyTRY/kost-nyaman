@extends('penyewa.layouts.guest')

@section('title', 'Masuk Portal Penyewa')

@section('content')
    <h2 class="text-xl font-extrabold">Masuk ke portal</h2>
    <p class="mt-1 text-sm text-muted">
        Gunakan nomor HP dan password yang diberikan pemilik kost.
    </p>

    <form method="POST" action="{{ route('penyewa.login.attempt', ['property' => $property->slug]) }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="identifier" class="block text-sm font-semibold text-ink">Nomor HP</label>
            <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus
                   autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent"
                   placeholder="0812xxxxxxx">
            @error('identifier')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent">
            @error('password')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" value="1"
                   class="rounded border-line text-accent focus:ring-accent">
            Ingat saya di perangkat ini
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-ink px-4 py-3 text-sm font-bold text-white transition hover:bg-accent">
            Masuk
        </button>
    </form>

    @php
        $wa = preg_replace('/\D/', '', (string) ($owner?->phone ?? $property->no_hp ?? config('kost.whatsapp')));
        if (str_starts_with($wa, '0')) {
            $wa = '62'.substr($wa, 1);
        }
    @endphp

    <div class="mt-6 border-t border-line pt-5 text-sm text-muted">
        <p>Belum punya akun atau lupa password?</p>
        @if ($wa)
            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
               class="mt-1 inline-flex font-bold text-accent hover:underline">
                Hubungi {{ $owner?->name ?? 'pemilik kost' }} via WhatsApp
            </a>
        @else
            <p class="mt-1 font-semibold text-ink">Hubungi pemilik kost untuk dibuatkan akun.</p>
        @endif
    </div>
@endsection
