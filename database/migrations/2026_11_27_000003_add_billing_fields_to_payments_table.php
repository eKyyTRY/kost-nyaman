<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('contract_id')->nullable()->after('id')->constrained('contracts')->nullOnDelete();
            $table->string('nomor_invoice')->nullable()->after('contract_id');
            $table->date('jatuh_tempo')->nullable()->after('periode');
            $table->decimal('denda', 12, 2)->default(0)->after('nominal');
            $table->string('metode_bayar')->nullable()->after('tanggal_pembayaran');
            $table->string('bukti_bayar')->nullable()->after('metode_bayar');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('status')->default('belum_lunas')->change();
        });

        DB::table('payments')->orderBy('id')->get()->each(function ($payment) {
            $contract = DB::table('contracts')
                ->where('penghuni_id', $payment->penghuni_id)
                ->where('status', 'aktif')
                ->first()
                ?? DB::table('contracts')
                    ->where('penghuni_id', $payment->penghuni_id)
                    ->latest('id')
                    ->first();

            if ($contract) {
                DB::table('payments')->where('id', $payment->id)->update([
                    'contract_id' => $contract->id,
                    'nomor_invoice' => 'INV-'.str_pad((string) $payment->id, 5, '0', STR_PAD_LEFT),
                ]);
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['penghuni_id']);
            $table->dropColumn('penghuni_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('penghuni_id')->nullable()->after('id')->constrained('penghunis')->nullOnDelete();
        });

        DB::table('payments')->whereNotNull('contract_id')->orderBy('id')->get()->each(function ($payment) {
            $contract = DB::table('contracts')->where('id', $payment->contract_id)->first();

            if ($contract) {
                DB::table('payments')->where('id', $payment->id)->update([
                    'penghuni_id' => $contract->penghuni_id,
                ]);
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->enum('status', ['lunas', 'belum_lunas', 'terlambat'])->default('belum_lunas')->change();
            $table->dropConstrainedForeignId('contract_id');
            $table->dropColumn(['nomor_invoice', 'jatuh_tempo', 'denda', 'metode_bayar', 'bukti_bayar']);
        });
    }
};
