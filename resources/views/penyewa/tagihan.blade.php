@extends('penyewa.layouts.app')

@section('title', 'Tagihan')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold">Tagihan saya</h1>
            <p class="mt-1 text-sm text-muted">Unggah bukti transfer agar pemilik kost bisa memverifikasi pembayaran.</p>
        </div>
        @if ($contract)
            <span class="rounded-full border border-line bg-white px-4 py-2 text-xs font-bold text-muted">
                Kamar {{ $contract->room?->nomor_kamar ?? '—' }}
            </span>
        @endif
    </div>

    <div class="mt-5 space-y-3">
        @forelse ($payments as $payment)
            <div class="rounded-2xl border border-line bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-base font-extrabold">Periode {{ $payment->periode }}</p>
                        <p class="mt-0.5 text-[11px] text-muted">
                            {{ $payment->nomor_invoice ?? 'Tanpa invoice' }}
                            @if ($payment->jatuh_tempo)
                                · jatuh tempo {{ $payment->jatuh_tempo->format('d M Y') }}
                            @endif
                        </p>
                    </div>
                    <span class="shrink-0 rounded-full border px-2.5 py-1 text-[10px] font-bold {{ $payment->statusColor() }}">
                        {{ $payment->statusLabel() }}
                    </span>
                </div>

                <div class="mt-3 flex flex-wrap items-end justify-between gap-3 border-t border-line pt-3">
                    <div class="text-sm">
                        <p class="font-extrabold">Rp {{ number_format($payment->total(), 0, ',', '.') }}</p>
                        @if ((float) $payment->denda > 0)
                            <p class="text-[11px] text-muted">
                                Sewa Rp {{ number_format((float) $payment->nominal, 0, ',', '.') }}
                                + denda Rp {{ number_format((float) $payment->denda, 0, ',', '.') }}
                            </p>
                        @endif
                        @if ($payment->tanggal_pembayaran)
                            <p class="text-[11px] text-muted">Dibayar {{ $payment->tanggal_pembayaran->format('d M Y') }}</p>
                        @endif
                    </div>

                    @if ($payment->bukti_bayar)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->bukti_bayar) }}"
                           target="_blank" rel="noopener"
                           class="rounded-xl border border-line px-3 py-2 text-xs font-bold text-muted transition hover:border-ink hover:text-ink">
                            Lihat bukti
                        </a>
                    @endif

                    @if ($payment->proof)
                        <a href="{{ route('verifikasi.bukti', ['proof' => $payment->proof->public_id]) }}"
                           target="_blank" rel="noopener"
                           class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:border-emerald-400">
                            Verifikasi
                        </a>
                    @endif
                </div>

                @if (! in_array($payment->status, ['lunas', 'batal'], true))
                    <details class="mt-3 rounded-xl border border-line bg-cream px-4 py-3">
                        <summary class="cursor-pointer text-xs font-bold text-ink">
                            {{ $payment->bukti_bayar ? 'Ganti bukti pembayaran' : 'Unggah bukti pembayaran' }}
                        </summary>

                        <form method="POST" action="{{ route('penyewa.tagihan.bukti', ['payment' => $payment->id]) }}"
                              enctype="multipart/form-data" class="mt-3 space-y-3">
                            @csrf

                            <div>
                                <label for="bukti-{{ $payment->id }}" class="block text-xs font-bold text-ink">File bukti (JPG, PNG, atau PDF, maks. 2 MB)</label>
                                <input id="bukti-{{ $payment->id }}" name="bukti" type="file" required
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       class="mt-1 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-bold file:text-white">
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="metode-{{ $payment->id }}" class="block text-xs font-bold text-ink">Metode</label>
                                    <select id="metode-{{ $payment->id }}" name="metode_bayar" required
                                            class="mt-1 block w-full rounded-lg border-line bg-white px-3 py-2 text-xs focus:border-accent focus:ring-accent">
                                        <option value="transfer">Transfer bank</option>
                                        <option value="qris">QRIS</option>
                                        <option value="dompet_digital">Dompet digital</option>
                                        <option value="cash">Tunai</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="tanggal-{{ $payment->id }}" class="block text-xs font-bold text-ink">Tanggal bayar</label>
                                    <input id="tanggal-{{ $payment->id }}" name="tanggal_pembayaran" type="date" required
                                           max="{{ now()->toDateString() }}"
                                           class="mt-1 block w-full rounded-lg border-line bg-white px-3 py-2 text-xs focus:border-accent focus:ring-accent">
                                </div>
                            </div>

                            <button type="submit"
                                    class="rounded-xl bg-ink px-4 py-2.5 text-xs font-bold text-white transition hover:bg-accent">
                                Kirim bukti
                            </button>
                        </form>
                    </details>
                @endif
            </div>
        @empty
            <p class="rounded-2xl border border-dashed border-line bg-white px-4 py-8 text-center text-sm text-muted">
                Belum ada tagihan untuk akun ini.
            </p>
        @endforelse
    </div>
@endsection
