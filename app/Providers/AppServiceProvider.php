<?php

namespace App\Providers;

use App\Models\Contract;
use App\Models\Payment;
use App\Models\User;
use App\Observers\ContractObserver;
use App\Observers\PaymentObserver;
use App\Observers\UserObserver;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Contract::observe(ContractObserver::class);
        Payment::observe(PaymentObserver::class);
        User::observe(UserObserver::class);

        Event::listen(Login::class, function (Login $event): void {
            AuditLogger::record(
                'login',
                'auth',
                'Login berhasil: '.$event->user->email,
                $event->user,
                null,
                null,
                null,
                $event->user,
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if ($event->user === null) {
                return;
            }

            AuditLogger::record(
                'logout',
                'auth',
                'Logout: '.$event->user->email,
                $event->user,
                null,
                null,
                null,
                $event->user,
            );
        });
    }
}
