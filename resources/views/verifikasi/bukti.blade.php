<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Bukti Pembayaran — {{ config('kost.name') }}</title>
    <x-favicon />
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-cream font-sans text-ink antialiased">
    @php
        $verified = $result['chain_ok'] && $result['prev_ok'] && $result['file_ok'] !== false;
        $payment = $proof->payment;
        $contract = $payment?->contract;
    @endphp

    <div class="mx-auto flex min-h-screen max-w-xl flex-col justify-center px-4 py-10">
        <a href="{{ url('/') }}" class="mb-6 inline-flex items-center gap-2 text-lg font-extrabold tracking-tight">
            {{ config('kost.name') }}<span class="text-accent">.</span>
        </a>

        <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-card">
            <div class="border-b border-line px-6 py-6 {{ $verified ? 'bg-emerald-50' : 'bg-red-50' }}">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] {{ $verified ? 'text-emerald-700' : 'text-red-700' }}">
                    Verifikasi bukti pembayaran
                </p>
                <h1 class="mt-2 text-2xl font-extrabold">
                    {{ $verified ? 'Terverifikasi' : 'Tidak cocok' }}
                </h1>
                <p class="mt-1 text-sm {{ $verified ? 'text-emerald-800' : 'text-red-800' }}">
                    @if ($verified)
                        {{ $result['file_ok'] === null
                            ? 'Rantai catatan cocok. Bukti ini dicatat manual tanpa file.'
                            : 'Hash file dan rantai catatan cocok dengan yang tersimpan.' }}
                    @else
                        Data bukti pembayaran tidak cocok dengan catatan aslinya.
                    @endif
                </p>
            </div>

            <div class="space-y-3 px-6 py-6 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Invoice</span>
                    <span class="font-semibold">{{ $payment?->nomor_invoice ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Properti</span>
                    <span class="font-semibold">{{ $contract?->property?->nama ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Periode</span>
                    <span class="font-semibold">{{ $payment?->periode ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Nominal</span>
                    <span class="font-semibold">Rp {{ number_format((float) $proof->amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Metode</span>
                    <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', (string) $proof->method)) ?: '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Tanggal bayar</span>
                    <span class="font-semibold">{{ $proof->paid_at?->format('d M Y') ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-muted">Dicatat</span>
                    <span class="font-semibold">{{ $proof->created_at?->format('d M Y H:i') ?? '—' }}</span>
                </div>
            </div>

            <div class="border-t border-line bg-cream px-6 py-5 text-xs text-muted">
                <p class="font-bold uppercase tracking-wider text-ink">Jejak kriptografis</p>
                <p class="mt-2 break-all font-mono text-[11px]">file: {{ $proof->file_hash }}</p>
                <p class="mt-1 break-all font-mono text-[11px]">chain: {{ $proof->hash_self }}</p>

                <ul class="mt-3 space-y-1">
                    <li>{{ $result['file_ok'] === null ? '—' : ($result['file_ok'] ? '✓' : '✗') }} Hash file bukti</li>
                    <li>{{ $result['chain_ok'] ? '✓' : '✗' }} Hash catatan</li>
                    <li>{{ $result['prev_ok'] ? '✓' : '✗' }} Sambungan rantai sebelumnya</li>
                </ul>

                <p class="mt-4 leading-relaxed">
                    Halaman ini hanya menampilkan data pembayaran. Data pribadi penghuni tidak disimpan di rantai verifikasi.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
