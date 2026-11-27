<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('penghuni_id')->constrained('penghunis')->cascadeOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('deposit', 12, 2)->default(0);
            $table->string('status')->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'status']);
            $table->index(['penghuni_id', 'status']);
        });

        $rooms = DB::table('rooms')->get()->keyBy('id');

        DB::table('penghunis')->orderBy('id')->get()->each(function ($penghuni) use ($rooms) {
            $room = $rooms->get($penghuni->room_id);

            if (! $room) {
                return;
            }

            DB::table('contracts')->insert([
                'property_id' => $room->property_id ?? 1,
                'room_id' => $penghuni->room_id,
                'penghuni_id' => $penghuni->id,
                'tanggal_mulai' => $penghuni->tanggal_masuk ?? now()->toDateString(),
                'tanggal_selesai' => null,
                'harga_sewa' => $room->harga ?? 0,
                'deposit' => 0,
                'status' => $penghuni->status === 'aktif' ? 'aktif' : 'selesai',
                'catatan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        Schema::table('penghunis', function (Blueprint $table) {
            $table->string('nik', 32)->nullable()->after('nama');
            $table->string('kontak_darurat')->nullable()->after('no_hp');
        });

        Schema::table('penghunis', function (Blueprint $table) {
            $table->string('status')->default('aktif')->change();
        });

        Schema::table('penghunis', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropColumn(['room_id', 'tanggal_masuk']);
        });

        DB::table('contracts')->where('status', 'aktif')->get()->each(function ($contract) {
            DB::table('rooms')->where('id', $contract->room_id)->update(['status' => 'terisi']);
        });
    }

    public function down(): void
    {
        Schema::table('penghunis', function (Blueprint $table) {
            $table->foreignId('room_id')->nullable()->after('alamat')->constrained('rooms')->nullOnDelete();
            $table->date('tanggal_masuk')->nullable()->after('room_id');
        });

        DB::table('contracts')->where('status', 'aktif')->orderBy('id')->get()->each(function ($contract) {
            DB::table('penghunis')->where('id', $contract->penghuni_id)->update([
                'room_id' => $contract->room_id,
                'tanggal_masuk' => $contract->tanggal_mulai,
            ]);
        });

        Schema::table('penghunis', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->change();
            $table->dropColumn(['nik', 'kontak_darurat']);
        });

        Schema::dropIfExists('contracts');
    }
};
