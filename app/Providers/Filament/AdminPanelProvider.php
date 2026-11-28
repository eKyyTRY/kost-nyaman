<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Filament\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Vite;
use Illuminate\Support\HtmlString;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Models\Complaint;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->registration(Register::class)
            ->brandName(new HtmlString(e(config('kost.name', 'KostNyaman')).'<span style="color:#FF5A1F">.</span>'))
            ->favicon(asset('favicon.ico'))
            ->darkMode(false)
            ->colors([
                'primary' => Color::Orange,
            ])
            ->font(
                'Plus Jakarta Sans',
                url: 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
            )
            ->databaseNotifications()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
                ->authMiddleware([
                    Authenticate::class,
                ])
                ->bootUsing(function (Panel $panel) {
                    if (Auth::check() && Auth::user()->isOwner()) {
                        $propertyIds = Auth::user()->accessiblePropertyIds();

                        $jumlahKeluhanBaru = Complaint::where('status', 'baru')
                            ->whereHas('room', fn ($query) => $query->whereIn('property_id', $propertyIds))
                            ->count();

                        if ($jumlahKeluhanBaru > 0) {
                            Notification::make()
                                ->title('Ada Keluhan Baru')
                                ->body("Terdapat {$jumlahKeluhanBaru} keluhan yang belum diproses.")
                                ->warning()
                                ->sendToDatabase(Auth::user());
                        }

                        $bulanIni = now()->format('Y-m');
                        $jumlahBelumLunas = Payment::where('periode', $bulanIni)
                            ->whereIn('status', ['belum_lunas', 'terlambat'])
                            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
                            ->count();

                        if ($jumlahBelumLunas > 0) {
                            Notification::make()
                                ->title('Pengingat Pembayaran')
                                ->body("Terdapat {$jumlahBelumLunas} penghuni yang belum membayar untuk periode {$bulanIni}.")
                                ->danger()
                                ->sendToDatabase(Auth::user());
                        }
                    }
                });
    }

    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn () => app(Vite::class)('resources/css/filament/admin/theme.css'),
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn () => view('filament.chat-widget'),
        );
    }
}
