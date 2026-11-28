<x-filament-panels::page>
    <div class="kost-dash">
        <header class="kost-dash__hero">
            <div class="kost-dash__hero-text">
                <p class="kost-dash__eyebrow">
                    <span class="kost-dash__dot"></span>
                    Data Technology &middot; {{ $kpi['periode'] ?? now()->translatedFormat('F Y') }}
                </p>
                <h1 class="kost-dash__title">Analitik <span>properti</span>.</h1>
                <p class="kost-dash__subtitle">
                    Ringkasan okupansi, arus kas, dan piutang dari tabel mart — bukan query langsung ke tabel transaksi.
                </p>
            </div>
        </header>

        <section class="kost-card">
            {{ $this->form }}
        </section>

        <div class="kost-kpi-grid">
            <article class="kost-kpi">
                <div class="kost-kpi__top">
                    <span class="kost-kpi__label">Okupansi</span>
                </div>
                <p class="kost-kpi__value">{{ $kpi['okupansi'] ?? '0%' }}</p>
                <p class="kost-kpi__meta">{{ $kpi['okupansi_meta'] ?? 'Belum ada kamar' }}</p>
            </article>
            <article class="kost-kpi">
                <div class="kost-kpi__top">
                    <span class="kost-kpi__label">Pemasukan</span>
                </div>
                <p class="kost-kpi__value">{{ $kpi['pemasukan'] ?? 'Rp 0' }}</p>
                <p class="kost-kpi__meta">Tagihan lunas periode ini</p>
            </article>
            <article class="kost-kpi">
                <div class="kost-kpi__top">
                    <span class="kost-kpi__label">Piutang</span>
                </div>
                <p class="kost-kpi__value">{{ $kpi['piutang'] ?? 'Rp 0' }}</p>
                <p class="kost-kpi__meta">Sisa tagihan belum lunas</p>
            </article>
            <article class="kost-kpi kost-kpi--dark">
                <div class="kost-kpi__top">
                    <span class="kost-kpi__label">ARPU / kamar</span>
                </div>
                <p class="kost-kpi__value">{{ $kpi['arpu'] ?? 'Rp 0' }}</p>
                <p class="kost-kpi__meta">Laba periode ini {{ $kpi['laba'] ?? 'Rp 0' }}</p>
            </article>
        </div>

        <div class="kost-dash__grid">
            <section class="kost-card">
                <div class="kost-card__head">
                    <div>
                        <p class="kost-card__title">Tren 6 bulan terakhir</p>
                        <p class="kost-card__hint">Pemasukan lunas dibanding pengeluaran operasional.</p>
                    </div>
                    <div class="kost-legend">
                        <span><i class="kost-legend__in"></i>Masuk</span>
                        <span><i class="kost-legend__out"></i>Keluar</span>
                    </div>
                </div>

                <div class="kost-chart">
                    @foreach ($series as $month)
                        <div class="kost-chart__col">
                            <div class="kost-chart__bars">
                                <span class="kost-chart__bar kost-chart__bar--in" style="height: {{ max($month['revenue_height'], 2) }}%"></span>
                                <span class="kost-chart__bar kost-chart__bar--out" style="height: {{ max($month['expense_height'], 2) }}%"></span>
                            </div>
                            <span class="kost-chart__label">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="kost-card">
                <div class="kost-card__head">
                    <div>
                        <p class="kost-card__title">Per properti</p>
                        <p class="kost-card__hint">Okupansi dan pemasukan periode ini.</p>
                    </div>
                </div>

                @forelse ($properties as $property)
                    <div class="kost-prop">
                        <div>
                            <p class="kost-prop__name">{{ $property['nama'] }}</p>
                            <p class="kost-prop__meta">Piutang {{ $property['piutang'] }}</p>
                            <div class="kost-prop__bar">
                                <i style="width: {{ $property['okupansi'] }}%"></i>
                            </div>
                        </div>
                        <div class="kost-prop__amount">
                            <strong>{{ $property['pemasukan'] }}</strong>
                            <span>{{ $property['okupansi'] }}% okupansi</span>
                        </div>
                    </div>
                @empty
                    <p class="kost-empty">Belum ada properti.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-filament-panels::page>
