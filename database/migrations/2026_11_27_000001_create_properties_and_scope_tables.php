<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        $propertyId = DB::table('properties')->insertGetId([
            'nama' => 'Kost Utama',
            'alamat' => 'Jl. Raya Utama No. 123, Pusat Kota',
            'kota' => null,
            'no_hp' => null,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::table('rooms', function (Blueprint $table) use ($propertyId) {
            $table->foreignId('property_id')->default($propertyId)->after('id')->constrained('properties')->cascadeOnDelete();
            $table->string('tipe')->nullable()->after('nomor_kamar');
            $table->string('lantai')->nullable()->after('tipe');
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->string('status')->default('kosong')->change();
        });

        Schema::table('expenses', function (Blueprint $table) use ($propertyId) {
            $table->foreignId('property_id')->default($propertyId)->after('id')->constrained('properties')->cascadeOnDelete();
            $table->string('vendor')->nullable()->after('keterangan');
            $table->string('bukti')->nullable()->after('vendor');
        });

        Schema::table('facilities', function (Blueprint $table) use ($propertyId) {
            $table->foreignId('property_id')->default($propertyId)->after('id')->constrained('properties')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1)->after('tipe');
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('property_id');
            $table->dropColumn('jumlah');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('property_id');
            $table->dropColumn(['vendor', 'bukti']);
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->enum('status', ['terisi', 'kosong', 'booking', 'perbaikan'])->default('kosong')->change();
            $table->dropConstrainedForeignId('property_id');
            $table->dropColumn(['tipe', 'lantai']);
        });

        Schema::dropIfExists('properties');
    }
};
