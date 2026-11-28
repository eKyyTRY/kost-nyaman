<?php

namespace App\Services;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

final class TenantAccount
{
    /**
     * Buat atau reset akun portal penyewa dengan kredensial yang ditentukan pemilik.
     *
     * @return array{user: User, password: string, login_url: ?string}
     */
    public static function activate(Penghuni $penghuni, ?string $phone = null, ?string $password = null): array
    {
        $phone = self::normalizePhone($phone ?? $penghuni->no_hp);

        if ($phone === null) {
            throw new RuntimeException('Nomor HP penghuni belum diisi, jadi akun portal belum bisa dibuat.');
        }

        $phoneTaken = User::query()
            ->where('phone', $phone)
            ->when($penghuni->user_id, fn ($query, $userId) => $query->whereKeyNot($userId))
            ->exists();

        if ($phoneTaken) {
            throw new RuntimeException('Nomor HP ini sudah dipakai akun lain.');
        }

        $plainPassword = $password ?: Str::password(10, symbols: false);
        $user = $penghuni->user;

        if ($user === null) {
            $user = User::create([
                'name' => $penghuni->nama,
                'email' => 'penyewa-'.$penghuni->id.'-'.Str::lower(Str::random(6)).'@portal.kostnyaman.local',
                'phone' => $phone,
                'password' => Hash::make($plainPassword),
                'role' => 'penyewa',
                'is_active' => true,
            ]);

            $penghuni->user()->associate($user)->save();
        } else {
            $user->forceFill([
                'name' => $penghuni->nama,
                'phone' => $phone,
                'password' => Hash::make($plainPassword),
                'is_active' => true,
            ])->save();
        }

        return [
            'user' => $user,
            'password' => $plainPassword,
            'login_url' => self::loginUrl($penghuni),
        ];
    }

    public static function findForLogin(string $identifier): ?User
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        $user = User::query()->where('email', $identifier)->first();

        if ($user !== null) {
            return $user;
        }

        $phone = self::normalizePhone($identifier);

        return $phone === null
            ? null
            : User::query()->where('phone', $phone)->first();
    }

    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public static function loginUrl(Penghuni $penghuni): ?string
    {
        $property = $penghuni->activeContract?->property
            ?? $penghuni->contracts()->with('property')->latest('id')->first()?->property;

        return $property?->slug
            ? route('penyewa.login', ['property' => $property->slug])
            : null;
    }
}
