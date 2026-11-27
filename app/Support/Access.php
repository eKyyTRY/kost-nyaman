<?php

namespace App\Support;

use App\Models\User;

final class Access
{
    /**
     * Properti yang boleh diakses user yang sedang login.
     *
     * @return array<int>
     */
    public static function propertyIds(): array
    {
        $user = auth()->user();

        return $user instanceof User ? $user->accessiblePropertyIds() : [];
    }
}
