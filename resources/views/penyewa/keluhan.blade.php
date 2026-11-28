@extends('penyewa.layouts.app')

@section('title', 'Keluhan')

@section('content')
    <h1 class="text-2xl font-extrabold">Keluhan & perbaikan</h1>
    <p class="mt-1 text-sm text-muted">Sampaikan masalah kamar atau fasilitas. Pemilik kost akan menindaklanjuti.</p>

    <form method="POST" action="{{ route('penyewa.keluhan.store') }}"
          class="mt-5 space-y-3 rounded-2xl border border-line bg-white p-4">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-semibold text-ink">Judul keluhan</label>
            <input id="judul" name="judul" type="text" required maxlength="150" value="{{ old('judul') }}"
                   class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent"
                   placeholder="Contoh: AC kamar tidak dingin">
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label for="kategori" class="block text-sm font-semibold text-ink">Kategori</label>
                <select id="kategori" name="kategori" required
                        class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent">
                    <option value="listrik">Listrik</option>
                    <option value="air">Air</option>
                    <option value="internet">Internet</option>
                    <option value="kebersihan">Kebersihan</option>
                    <option value="perbaikan" selected>Perbaikan</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div>
                <label for="prioritas" class="block text-sm font-semibold text-ink">Prioritas</label>
                <select id="prioritas" name="prioritas" required
                        class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent">
                    <option value="rendah">Rendah</option>
                    <option value="sedang" selected>Sedang</option>
                    <option value="tinggi">Tinggi</option>
                </select>
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold text-ink">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="2000"
                      class="mt-1.5 block w-full rounded-xl border-line bg-cream px-4 py-3 text-sm focus:border-accent focus:ring-accent"
                      placeholder="Jelaskan masalahnya sedetail mungkin.">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit"
                class="rounded-xl bg-ink px-4 py-3 text-sm font-bold text-white transition hover:bg-accent">
            Kirim keluhan
        </button>
    </form>

    <h2 class="mt-7 text-base font-extrabold">Riwayat keluhan</h2>
    <div class="mt-3 space-y-2">
        @forelse ($complaints as $complaint)
            <div class="rounded-2xl border border-line bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold">{{ $complaint->judul }}</p>
                        <p class="mt-0.5 text-[11px] text-muted">
                            {{ ucfirst($complaint->kategori ?? 'lainnya') }} ·
                            {{ $complaint->created_at?->format('d M Y') }}
                        </p>
                    </div>
                    <span class="shrink-0 rounded-full border px-2 py-0.5 text-[10px] font-bold
                        {{ $complaint->status === 'selesai' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($complaint->status === 'diproses' ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-orange-200 bg-orange-50 text-orange-700') }}">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </div>
                @if ($complaint->deskripsi)
                    <p class="mt-2 text-xs leading-relaxed text-muted">{{ $complaint->deskripsi }}</p>
                @endif
            </div>
        @empty
            <p class="rounded-2xl border border-dashed border-line bg-white px-4 py-8 text-center text-sm text-muted">
                Belum ada keluhan yang dikirim.
            </p>
        @endforelse
    </div>
@endsection
