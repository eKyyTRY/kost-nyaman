@extends('penyewa.layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-semibold text-muted">Selamat datang,</p>
            <h1 class="text-2xl font-extrabold">{{ $penghuni->nama }}</h1>
        </div>
        @if ($contract)
            <span class="rounded-full border border-line bg-white px-4 py-2 text-xs font-bold text-muted">
                Kamar {{ $contract->room?->nomor_kamar ?? '—' }}
            </span>
        @endif
    </div>

    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-2xl border border-line bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Kamar</p>
            <p class="mt-2 text-lg font-extrabold">{{ $contract?->room?->nomor_kamar ?? '—' }}</p>
        </div>
        <div class="rounded-2xl border border-line bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Sewa berakhir</p>
            <p class="mt-2 text-lg font-extrabold">
                {{ $contract?->tanggal_selesai?->format('d M Y') ?? '—' }}
            </p>
        </div>
        <div class="rounded-2xl border border-line bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Tagihan aktif</p>
            <p class="mt-2 text-lg font-extrabold">{{ $jumlahBelumLunas }}</p>
            <p class="text-[11px] text-muted">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-line bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-wider text-muted">Keluhan aktif</p>
            <p class="mt-2 text-lg font-extrabold">{{ $jumlahKeluhanAktif }}</p>
        </div>
    </div>

    <section class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold">Tagihan terakhir</h2>
            <a href="{{ route('penyewa.tagihan') }}" class="text-xs font-bold text-accent hover:underline">Lihat semua</a>
        </div>

        <div class="mt-3 space-y-2">
            @forelse ($tagihan as $payment)
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-line bg-white px-4 py-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold">{{ $payment->periode }}</p>
                        <p class="text-[11px] text-muted">
                            {{ $payment->nomor_invoice ?? 'Tanpa invoice' }}
                            @if ($payment->jatuh_tempo)
                                · jatuh tempo {{ $payment->jatuh_tempo->format('d M Y') }}
                            @endif
                        </p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm font-extrabold">Rp {{ number_format($payment->total(), 0, ',', '.') }}</p>
                        <span class="mt-1 inline-flex rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $payment->statusColor() }}">
                            {{ $payment->statusLabel() }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-line bg-white px-4 py-6 text-center text-sm text-muted">
                    Belum ada tagihan.
                </p>
            @endforelse
        </div>
    </section>

    <section class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold">Keluhan terakhir</h2>
            <a href="{{ route('penyewa.keluhan') }}" class="text-xs font-bold text-accent hover:underline">Lihat semua</a>
        </div>

        <div class="mt-3 space-y-2">
            @forelse ($keluhan as $complaint)
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-line bg-white px-4 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold">{{ $complaint->judul }}</p>
                        <p class="text-[11px] text-muted">{{ $complaint->created_at?->format('d M Y') }}</p>
                    </div>
                    <span class="shrink-0 rounded-full border px-2 py-0.5 text-[10px] font-bold
                        {{ $complaint->status === 'selesai' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($complaint->status === 'diproses' ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-orange-200 bg-orange-50 text-orange-700') }}">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-line bg-white px-4 py-6 text-center text-sm text-muted">
                    Belum ada keluhan.
                </p>
            @endforelse
        </div>
    </section>
@endsection
