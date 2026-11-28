<?php

namespace App\Observers;

use App\Models\User;
use App\Services\AuditLogger;

class UserObserver
{
    public function created(User $user): void
    {
        AuditLogger::record(
            'created',
            'user',
            "Akun {$user->name} ({$user->role}) dibuat",
            $user,
            null,
            $user->only(['name', 'email', 'phone', 'role', 'is_active']),
        );
    }

    public function updated(User $user): void
    {
        $changes = collect($user->getChanges())
            ->only(['name', 'email', 'phone', 'role', 'is_active'])
            ->all();

        if ($changes === []) {
            return;
        }

        $before = collect($user->getOriginal())->only(array_keys($changes))->all();

        AuditLogger::record(
            'updated',
            'user',
            "Akun {$user->name} diperbarui",
            $user,
            $before,
            $changes,
        );
    }

    public function deleted(User $user): void
    {
        AuditLogger::record(
            'deleted',
            'user',
            "Akun {$user->name} ({$user->role}) dihapus",
            $user,
            $user->only(['name', 'email', 'phone', 'role', 'is_active']),
            null,
        );
    }
}
