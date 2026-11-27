<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->foreignId('room_id')->nullable()->after('penghuni_id')->constrained('rooms')->nullOnDelete();
            $table->string('kategori')->nullable()->after('judul');
            $table->date('tanggal_selesai')->nullable()->after('status');
        });

        Schema::table('repairs', function (Blueprint $table) {
            $table->foreignId('room_id')->nullable()->after('complaint_id')->constrained('rooms')->nullOnDelete();
            $table->string('vendor')->nullable()->after('biaya');
            $table->string('bukti')->nullable()->after('vendor');
        });
    }

    public function down(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_id');
            $table->dropColumn(['vendor', 'bukti']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_id');
            $table->dropColumn(['kategori', 'tanggal_selesai']);
        });
    }
};
