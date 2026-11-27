@props([
    'after' => null,
    'heading' => null,
    'subheading' => null,
])

@php
    use Filament\Livewire\SimpleUserMenu;
    use Filament\Support\Enums\Width;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;

    $renderHookScopes = $livewire?->getRenderHookScopes();
    $maxContentWidth ??= (filament()->getSimplePageMaxContentWidth() ?? Width::Large);

    if (is_string($maxContentWidth)) {
        $maxContentWidth = Width::tryFrom($maxContentWidth) ?? $maxContentWidth;
    }
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-simple-layout kost-auth">
        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <a href="#fi-main-content" class="fi-skip-link fi-sr-only">
                {{ __('filament-panels::layout.skip_to_content.label') }}
            </a>
        @endif

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <div class="fi-simple-layout-header">
                @if (filament()->hasDatabaseNotifications())
                    @livewire(filament()->getDatabaseNotificationsLivewireComponent(), [
                        'lazy' => filament()->hasLazyLoadedDatabaseNotifications(),
                        'position' => \Filament\Enums\DatabaseNotificationsPosition::Topbar,
                    ])
                @endif

                @if (filament()->hasUserMenu())
                    @livewire(SimpleUserMenu::class)
                @endif
            </div>
        @endif

        <div class="kost-auth__shell">
            <aside class="kost-auth__aside">
                <a href="{{ url('/') }}" class="kost-auth__brand">
                    <span class="kost-auth__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9M9.5 19v-5h5v5"/>
                        </svg>
                    </span>
                    <span class="kost-auth__brand-name">
                        {{ config('kost.name') }}<span class="kost-auth__dot">.</span>
                    </span>
                </a>

                <div class="kost-auth__pitch">
                    <p class="kost-auth__eyebrow">
                        <span class="kost-auth__eyebrow-dot"></span>
                        Dashboard pemilik kost
                    </p>

                    <h2 class="kost-auth__title">
                        Kost rapi.<br>
                        <span>Tanpa buku catatan.</span>
                    </h2>

                    <p class="kost-auth__desc">
                        Kamar, kontrak sewa, tagihan, dan laba bersih — semuanya dalam satu tempat.
                    </p>

                    <ul class="kost-auth__list">
                        <li>
                            <span class="kost-auth__check">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                                </svg>
                            </span>
                            Status kamar dan okupansi langsung terlihat
                        </li>
                        <li>
                            <span class="kost-auth__check">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                                </svg>
                            </span>
                            Tagihan, jatuh tempo, dan piutang tercatat
                        </li>
                        <li>
                            <span class="kost-auth__check">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                                </svg>
                            </span>
                            Laba bersih per properti, tanpa hitung manual
                        </li>
                    </ul>
                </div>

                <div class="kost-auth__stats">
                    <div class="kost-auth__stat">
                        <span class="kost-auth__stat-label">Okupansi</span>
                        <span class="kost-auth__stat-value">92%</span>
                    </div>
                    <div class="kost-auth__stat">
                        <span class="kost-auth__stat-label">Laba bersih</span>
                        <span class="kost-auth__stat-value">Rp 8,4 jt</span>
                    </div>
                    <div class="kost-auth__stat">
                        <span class="kost-auth__stat-label">Piutang</span>
                        <span class="kost-auth__stat-value">2 tagihan</span>
                    </div>
                </div>
            </aside>

            <div class="fi-simple-main-ctn kost-auth__main">
                <main
                    id="fi-main-content"
                    tabindex="-1"
                    @class([
                        'fi-simple-main',
                        ($maxContentWidth instanceof Width) ? "fi-width-{$maxContentWidth->value}" : $maxContentWidth,
                    ])
                >
                    {{ $slot }}
                </main>

                <p class="kost-auth__foot">
                    &copy; {{ date('Y') }} {{ config('kost.name') }} &middot;
                    <a href="{{ url('/') }}">Kembali ke halaman utama</a>
                </p>
            </div>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>
