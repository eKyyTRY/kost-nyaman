<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Akun pemilik lama belum punya relasi properti. Tanpa relasi ini mereka
     * tidak akan melihat data apa pun setelah scoping per properti aktif.
     *
     * Hanya properti pertama yang dipasang supaya akun lama tidak otomatis
     * mendapat akses ke seluruh properti milik pemilik lain.
     */
    public function up(): void
    {
        $propertyId = DB::table('properties')->orderBy('id')->value('id');

        if (! $propertyId) {
            return;
        }

        $ownerIds = DB::table('users')
            ->where('role', 'owner')
            ->whereNotExists(fn ($query) => $query
                ->select(DB::raw(1))
                ->from('property_user')
                ->whereColumn('property_user.user_id', 'users.id'))
            ->pluck('id');

        foreach ($ownerIds as $ownerId) {
            DB::table('property_user')->insert([
                'user_id' => $ownerId,
                'property_id' => $propertyId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};
