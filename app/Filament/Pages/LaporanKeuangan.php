<?php

namespace App\Filament\Pages;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Support\Access;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class LaporanKeuangan extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Laporan Keuangan';

    protected static UnitEnum|string|null $navigationGroup = 'Keuangan';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    protected string $view = 'filament.pages.laporan-keuangan';

    public ?array $data = [];

    public $totalPemasukan = 0;

    public $totalPengeluaran = 0;

    public $totalPiutang = 0;

    public $pendapatanBersih = 0;

    public function mount(): void
    {
        $this->form->fill([
            'property_id' => null,
            'bulan' => now()->format('m'),
            'tahun' => now()->format('Y'),
        ]);

        $this->hitungLaporan();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('Properti')
                    ->placeholder('Semua Properti')
                    ->options(fn () => Property::query()
                        ->whereIn('id', Access::propertyIds())
                        ->pluck('nama', 'id'))
                    ->live()
                    ->afterStateUpdated(fn () => $this->hitungLaporan()),
                Select::make('bulan')
                    ->label('Bulan')
                    ->options([
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                    ])
                    ->live()
                    ->afterStateUpdated(fn () => $this->hitungLaporan()),
                Select::make('tahun')
                    ->label('Tahun')
                    ->options(collect(range(now()->year, now()->year - 5))->mapWithKeys(fn ($y) => [$y => $y]))
                    ->live()
                    ->afterStateUpdated(fn () => $this->hitungLaporan()),
            ])
            ->statePath('data');
    }

    public function hitungLaporan(): void
    {
        $bulan = $this->data['bulan'] ?? now()->format('m');
        $tahun = $this->data['tahun'] ?? now()->format('Y');
        $propertyId = $this->data['property_id'] ?? null;
        $periode = $tahun.'-'.$bulan;

        $propertyIds = $propertyId
            ? array_intersect([(int) $propertyId], Access::propertyIds())
            : Access::propertyIds();

        $this->totalPemasukan = Payment::where('status', 'lunas')
            ->where('periode', $periode)
            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
            ->sum('nominal');

        $this->totalPiutang = Payment::whereIn('status', ['belum_lunas', 'terlambat'])
            ->where('periode', $periode)
            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
            ->sum('nominal');

        $this->totalPengeluaran = Expense::whereIn('property_id', $propertyIds)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->sum('nominal');

        $this->pendapatanBersih = $this->totalPemasukan - $this->totalPengeluaran;
    }
}
