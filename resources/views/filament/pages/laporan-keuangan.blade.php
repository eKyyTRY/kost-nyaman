<x-filament-panels::page>
    <div class="kost-report-filter">
        {{ $this->form }}
    </div>

    <div class="kost-report-grid">
        <div class="kost-stat-card">
            <p class="kost-stat-label">Total Pemasukan</p>
            <p class="kost-stat-value kost-stat-value-success">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </p>
        </div>

        <div class="kost-stat-card">
            <p class="kost-stat-label">Total Pengeluaran</p>
            <p class="kost-stat-value kost-stat-value-danger">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </p>
        </div>

        <div class="kost-stat-card">
            <p class="kost-stat-label">Piutang</p>
            <p class="kost-stat-value kost-stat-value-warning">
                Rp {{ number_format($totalPiutang, 0, ',', '.') }}
            </p>
        </div>

        <div class="kost-stat-card">
            <p class="kost-stat-label">Pendapatan Bersih</p>
            <p class="kost-stat-value kost-stat-value-info">
                Rp {{ number_format($pendapatanBersih, 0, ',', '.') }}
            </p>
        </div>
    </div>
</x-filament-panels::page>
