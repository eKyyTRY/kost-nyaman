<?php

namespace App\Filament\Widgets;

use App\Models\Room;
use App\Models\Penghuni;
use App\Models\Payment;
use App\Models\Expense;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalKamar = Room::count();
        $kamarTerisi = Room::where('status', 'terisi')->count();
        $kamarKosong = Room::where('status', 'kosong')->count();
        $jumlahPenghuni = Penghuni::where('status', 'aktif')->count();

        $bulanIni = now()->format('Y-m');
        $pembayaranBulanIni = Payment::where('periode', $bulanIni)->where('status', 'lunas')->sum('nominal');
        $belumLunas = Payment::where('periode', $bulanIni)->where('status', '!=', 'lunas')->count();

        $totalPemasukan = Payment::where('status', 'lunas')->sum('nominal');
        $totalPengeluaran = Expense::sum('nominal');
        $pendapatanBersih = $totalPemasukan - $totalPengeluaran;

        return [
            Stat::make('Total Kamar', $totalKamar)
                ->description("$kamarTerisi terisi, $kamarKosong kosong")
                ->color('info'),

            Stat::make('Jumlah Penghuni Aktif', $jumlahPenghuni)
                ->color('info'),

            Stat::make('Pembayaran Bulan Ini', 'Rp ' . number_format($pembayaranBulanIni, 0, ',', '.'))
                ->description("$belumLunas belum lunas")
                ->color('success'),

            Stat::make('Pendapatan Bersih', 'Rp ' . number_format($pendapatanBersih, 0, ',', '.'))
                ->color($pendapatanBersih >= 0 ? 'success' : 'danger'),
        ];
    }
}