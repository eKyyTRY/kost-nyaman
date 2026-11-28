@extends('penyewa.layouts.app')

@section('title', 'Kontrak')

@section('content')
    <h1 class="text-2xl font-extrabold">Kontrak sewa</h1>
    <p class="mt-1 text-sm text-muted">Riwayat sewa Anda. Hubungi pemilik kost untuk perpanjangan.</p>

    <div class="mt-5 space-y-3">
        @forelse ($contracts as $item)
            <div class="rounded-2xl border border-line bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-extrabold">{{ $item->property?->nama ?? 'Properti' }}</p>
                        <p class="mt-0.5 text-[11px] text-muted">Kamar {{ $item->room?->nomor_kamar ?? '—' }}</p>
                    </div>
                    <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-bold
                        {{ $item->status === 'aktif' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-gray-200 bg-gray-50 text-gray-600' }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <dl class="mt-3 grid grid-cols-2 gap-3 border-t border-line pt-3 text-sm">
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Mulai</dt>
                        <dd class="mt-0.5 font-semibold">{{ $item->tanggal_mulai?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Selesai</dt>
                        <dd class="mt-0.5 font-semibold">{{ $item->tanggal_selesai?->format('d M Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Harga sewa</dt>
                        <dd class="mt-0.5 font-semibold">Rp {{ number_format((float) $item->harga_sewa, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Deposit</dt>
                        <dd class="mt-0.5 font-semibold">Rp {{ number_format((float) $item->deposit, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if ($item->catatan)
                    <p class="mt-3 rounded-xl bg-cream px-3 py-2 text-xs leading-relaxed text-muted">{{ $item->catatan }}</p>
                @endif
            </div>
        @empty
            <p class="rounded-2xl border border-dashed border-line bg-white px-4 py-8 text-center text-sm text-muted">
                Belum ada kontrak sewa.
            </p>
        @endforelse
    </div>
@endsection
