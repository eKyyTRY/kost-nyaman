<x-filament-panels::page>
    <div class="kost-dash">

        {{-- HERO --}}
        <header class="kost-dash__hero">
            <div class="kost-dash__hero-text">
                <p class="kost-dash__eyebrow">
                    <span class="kost-dash__dot"></span>
                    {{ $role === 'owner' ? 'Pemilik Kost' : 'Admin Platform' }}
                    &middot;
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>

                <h1 class="kost-dash__title">
                    Selamat {{ $greeting }}, <span>{{ $firstName }}</span>.
                </h1>

                <p class="kost-dash__subtitle">
                    @if ($role === 'owner')
                        Ringkasan kamar, tagihan, dan laba kost Anda bulan ini.
                    @else
                        Kelola akun pemilik kost dan properti yang terdaftar di platform.
                    @endif
                </p>
            </div>

            <div class="kost-dash__actions">
                @if ($role === 'owner')
                    <a href="{{ \App\Filament\Resources\Penghunis\PenghuniResource::getUrl('create') }}" class="kost-btn kost-btn--ghost">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        Penghuni
                    </a>
                    <a href="{{ \App\Filament\Resources\Payments\PaymentResource::getUrl('create') }}" class="kost-btn kost-btn--accent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5 5 5-5 5"/>
                        </svg>
                        Catat Pembayaran
                    </a>
                @else
                    <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('index') }}" class="kost-btn kost-btn--ghost">
                        Kelola Pemilik
                    </a>
                    <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('create') }}" class="kost-btn kost-btn--accent">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        Tambah Pemilik Kost
                    </a>
                @endif
            </div>
        </header>

        {{-- KPI --}}
        <div class="kost-kpi-grid">
            @foreach ($stats as $stat)
                <article @class(['kost-kpi', 'kost-kpi--dark' => $stat['tone'] === 'dark'])>
                    <div class="kost-kpi__top">
                        <span class="kost-kpi__label">{{ $stat['label'] }}</span>
                        <span class="kost-kpi__icon">{!! $this->icon($stat['icon']) !!}</span>
                    </div>
                    <p class="kost-kpi__value">{{ $stat['value'] }}</p>
                    <p class="kost-kpi__meta">{{ $stat['meta'] }}</p>
                </article>
            @endforeach
        </div>

        @if ($role === 'owner')
            {{-- OWNER: ARUS KAS + PROPERTI --}}
            <div class="kost-dash__grid">
                <section class="kost-card">
                    <div class="kost-card__head">
                        <div>
                            <p class="kost-card__title">Arus kas 6 bulan terakhir</p>
                            <p class="kost-card__hint">Pemasukan lunas dibanding pengeluaran operasional.</p>
                        </div>
                        <div class="kost-legend">
                            <span><i class="kost-legend__in"></i>Masuk</span>
                            <span><i class="kost-legend__out"></i>Keluar</span>
                        </div>
                    </div>

                    @if (collect($chart)->sum('masuk') === 0 && collect($chart)->sum('keluar') === 0)
                        <p class="kost-empty">Belum ada transaksi dalam 6 bulan terakhir.</p>
                    @else
                        <div class="kost-chart">
                            @foreach ($chart as $month)
                                <div class="kost-chart__col">
                                    <div class="kost-chart__bars">
                                        <span class="kost-chart__bar kost-chart__bar--in" style="height: {{ max($month['masuk_height'], 2) }}%"></span>
                                        <span class="kost-chart__bar kost-chart__bar--out" style="height: {{ max($month['keluar_height'], 2) }}%"></span>
                                    </div>
                                    <span class="kost-chart__label">{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="kost-card">
                    <div class="kost-card__head">
                        <div>
                            <p class="kost-card__title">Properti Anda</p>
                            <p class="kost-card__hint">Okupansi dan pemasukan bulan ini.</p>
                        </div>
                    </div>

                    @forelse ($properties as $property)
                        <div class="kost-prop">
                            <div>
                                <p class="kost-prop__name">{{ $property['nama'] }}</p>
                                <p class="kost-prop__meta">{{ $property['terisi'] }} / {{ $property['kamar'] }} kamar terisi</p>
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
                        <p class="kost-empty">Belum ada properti. Tambahkan properti pertama Anda dari menu Properti.</p>
                    @endforelse
                </section>
            </div>

            {{-- OWNER: TAGIHAN BELUM LUNAS --}}
            <section class="kost-card">
                <div class="kost-card__head">
                    <div>
                        <p class="kost-card__title">Tagihan belum lunas</p>
                        <p class="kost-card__hint">Yang paling dekat jatuh tempo tampil lebih dulu.</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Payments\PaymentResource::getUrl('index') }}" class="kost-card__link">Semua tagihan</a>
                </div>

                @forelse ($unpaid as $payment)
                    <div class="kost-row">
                        <span class="kost-row__avatar">{{ mb_substr($payment['nama'], 0, 1) }}</span>
                        <div class="kost-row__main">
                            <p class="kost-row__name">{{ $payment['nama'] }}</p>
                            <p class="kost-row__meta">Kamar {{ $payment['kamar'] }} &middot; {{ $payment['jatuh_tempo'] }}</p>
                        </div>
                        <span @class([
                            'kost-pill',
                            'kost-pill--danger' => $payment['status'] === 'Terlambat',
                            'kost-pill--warn' => $payment['status'] !== 'Terlambat',
                        ])>{{ $payment['status'] }}</span>
                        <div class="kost-row__amount">
                            <strong>{{ $payment['nominal'] }}</strong>
                        </div>
                    </div>
                @empty
                    <p class="kost-empty">Tidak ada tagihan tertunggak. Semua sudah lunas.</p>
                @endforelse
            </section>
        @else
            {{-- ADMIN: PEMILIK KOST + PROPERTI TANPA PEMILIK --}}
            <div class="kost-dash__grid">
                <section class="kost-card">
                    <div class="kost-card__head">
                        <div>
                            <p class="kost-card__title">Pemilik kost terbaru</p>
                            <p class="kost-card__hint">Akun yang bergabung belakangan ini.</p>
                        </div>
                        <a href="{{ \App\Filament\Resources\Users\UserResource::getUrl('index') }}" class="kost-card__link">Kelola semua</a>
                    </div>

                    @forelse ($owners as $owner)
                        <div class="kost-row">
                            <span class="kost-row__avatar">{{ mb_substr($owner['nama'], 0, 1) }}</span>
                            <div class="kost-row__main">
                                <p class="kost-row__name">{{ $owner['nama'] }}</p>
                                <p class="kost-row__meta">{{ $owner['email'] }} &middot; bergabung {{ $owner['bergabung'] }}</p>
                            </div>
                            <span class="kost-pill kost-pill--muted">{{ $owner['properti'] }} properti</span>
                        </div>
                    @empty
                        <p class="kost-empty">Belum ada pemilik kost terdaftar.</p>
                    @endforelse
                </section>

                <section class="kost-card">
                    <div class="kost-card__head">
                        <div>
                            <p class="kost-card__title">Properti tanpa pemilik</p>
                            <p class="kost-card__hint">Tautkan ke akun pemilik lewat menu Pemilik Kost.</p>
                        </div>
                    </div>

                    @forelse ($orphanProperties as $property)
                        <div class="kost-row">
                            <span class="kost-row__avatar">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width:16px;height:16px">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 20V8l8-4 8 4v12M8 20v-6h8v6"/>
                                </svg>
                            </span>
                            <div class="kost-row__main">
                                <p class="kost-row__name">{{ $property['nama'] }}</p>
                                <p class="kost-row__meta">{{ $property['kota'] }} &middot; {{ $property['kamar'] }} kamar</p>
                            </div>
                            <span class="kost-pill kost-pill--warn">Tanpa pemilik</span>
                        </div>
                    @empty
                        <p class="kost-empty">Semua properti sudah terhubung ke akun pemilik.</p>
                    @endforelse
                </section>
            </div>
        @endif
    </div>
</x-filament-panels::page>
