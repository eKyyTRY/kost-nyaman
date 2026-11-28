<x-filament-panels::page>
    <div class="kost-dash">
        <header class="kost-dash__hero">
            <div class="kost-dash__hero-text">
                <p class="kost-dash__eyebrow">
                    <span class="kost-dash__dot"></span>
                    Data Technology &middot; Simulasi what-if
                </p>
                <h1 class="kost-dash__title">Digital <span>twin</span> properti.</h1>
                <p class="kost-dash__subtitle">
                    Ubah asumsi sewa, kamar, dan okupansi untuk melihat proyeksi arus kas 12 bulan. Model ini deterministik, bukan prediksi ML.
                </p>
            </div>
        </header>

        <section class="kost-card">
            {{ $this->form }}

            <div style="margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 0.6rem;">
                <button type="button" wire:click="simulate" class="kost-btn kost-btn--accent">
                    Jalankan simulasi
                </button>
                <span style="align-self: center; font-size: 0.72rem; color: var(--kost-muted);">
                    Skenario otomatis disimpan agar bisa dibandingkan.
                </span>
            </div>
        </section>

        @if ($results)
            <div class="kost-kpi-grid">
                <article class="kost-kpi">
                    <div class="kost-kpi__top">
                        <span class="kost-kpi__label">Pemasukan / bulan</span>
                    </div>
                    <p class="kost-kpi__value">Rp {{ number_format($results['summary']['monthly_revenue'], 0, ',', '.') }}</p>
                    <p class="kost-kpi__meta">{{ $results['summary']['occupied_after'] }} dari {{ $results['summary']['rooms_after'] }} kamar terisi</p>
                </article>
                <article class="kost-kpi">
                    <div class="kost-kpi__top">
                        <span class="kost-kpi__label">Laba / bulan</span>
                    </div>
                    <p class="kost-kpi__value">Rp {{ number_format($results['summary']['monthly_profit'], 0, ',', '.') }}</p>
                    <p class="kost-kpi__meta">Biaya Rp {{ number_format($results['summary']['monthly_expense'], 0, ',', '.') }}</p>
                </article>
                <article class="kost-kpi">
                    <div class="kost-kpi__top">
                        <span class="kost-kpi__label">Laba 12 bulan</span>
                    </div>
                    <p class="kost-kpi__value">Rp {{ number_format($results['summary']['profit_total'], 0, ',', '.') }}</p>
                    <p class="kost-kpi__meta">Pemasukan Rp {{ number_format($results['summary']['revenue_total'], 0, ',', '.') }}</p>
                </article>
                <article class="kost-kpi kost-kpi--dark">
                    <div class="kost-kpi__top">
                        <span class="kost-kpi__label">Asumsi</span>
                    </div>
                    <p class="kost-kpi__value">{{ number_format($results['assumptions']['occupancy_target'], 0) }}%</p>
                    <p class="kost-kpi__meta">
                        Sewa {{ $results['assumptions']['rent_change_percent'] > 0 ? '+' : '' }}{{ $results['assumptions']['rent_change_percent'] }}%
                        &middot; {{ $results['assumptions']['add_rooms'] }} kamar baru
                    </p>
                </article>
            </div>

            <section class="kost-card">
                <div class="kost-card__head">
                    <div>
                        <p class="kost-card__title">Proyeksi 12 bulan — {{ $scenarioName }}</p>
                        <p class="kost-card__hint">Pemasukan, biaya, dan laba per bulan dari skenario ini.</p>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="kost-table">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="kost-table__num">Pemasukan</th>
                                <th class="kost-table__num">Biaya</th>
                                <th class="kost-table__num">Laba</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results['projection'] as $row)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $row['period'])->translatedFormat('F Y') }}</td>
                                    <td class="kost-table__num">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                                    <td class="kost-table__num">Rp {{ number_format($row['expenses'], 0, ',', '.') }}</td>
                                    <td class="kost-table__num">Rp {{ number_format($row['profit'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        <section class="kost-card">
            <div class="kost-card__head">
                <div>
                    <p class="kost-card__title">Skenario terakhir</p>
                    <p class="kost-card__hint">Hasil simulasi tersimpan untuk dibandingkan.</p>
                </div>
            </div>

            @forelse ($recent as $scenario)
                <div class="kost-prop">
                    <div>
                        <p class="kost-prop__name">{{ $scenario['nama'] }}</p>
                        <p class="kost-prop__meta">{{ $scenario['properti'] }} &middot; {{ $scenario['dibuat'] }}</p>
                    </div>
                    <div class="kost-prop__amount">
                        <strong>{{ $scenario['laba'] }}</strong>
                        <span>laba 12 bulan</span>
                    </div>
                </div>
            @empty
                <p class="kost-empty">Belum ada skenario yang dijalankan.</p>
            @endforelse
        </section>
    </div>
</x-filament-panels::page>
