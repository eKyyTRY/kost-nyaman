<?php

namespace App\Filament\Pages;

use App\Models\FactOccupancy;
use App\Models\FactReceivable;
use App\Models\FactRevenue;
use App\Models\Property;
use App\Services\AnalyticsMart;
use App\Support\Access;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use UnitEnum;

class Analitik extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationLabel = 'Analitik';

    protected static ?string $title = 'Analitik properti';

    protected static UnitEnum|string|null $navigationGroup = 'Data & Analitik';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.analitik';

    public ?array $data = [];

    /** @var array<int, array{period: string, label: string, revenue: float, expenses: float, profit: float, revenue_height: int, expense_height: int}> */
    public array $series = [];

    /** @var array<string, string> */
    public array $kpi = [];

    /** @var array<int, array{nama: string, okupansi: int, pemasukan: string, piutang: string}> */
    public array $properties = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(['property_id' => null]);

        $this->ensureFacts();
        $this->refreshData();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('Properti')
                    ->placeholder('Semua properti')
                    ->options(fn (): array => Property::query()
                        ->whereIn('id', Access::propertyIds())
                        ->pluck('nama', 'id')
                        ->all())
                    ->live()
                    ->afterStateUpdated(fn () => $this->refreshData()),
            ])
            ->statePath('data');
    }

    public function refreshData(): void
    {
        $propertyIds = $this->selectedPropertyIds();
        $periods = $this->periods();

        $occupancy = FactOccupancy::query()
            ->whereIn('property_id', $propertyIds)
            ->whereIn('period', $periods)
            ->get()
            ->groupBy('period');

        $revenue = FactRevenue::query()
            ->whereIn('property_id', $propertyIds)
            ->whereIn('period', $periods)
            ->get()
            ->groupBy('period');

        $receivables = FactReceivable::query()
            ->whereIn('property_id', $propertyIds)
            ->whereIn('period', $periods)
            ->get()
            ->groupBy('period');

        $maxValue = 1;

        foreach ($periods as $period) {
            $maxValue = max(
                $maxValue,
                (float) $revenue->get($period, collect())->sum('revenue'),
                (float) $revenue->get($period, collect())->sum('expenses'),
            );
        }

        $this->series = array_map(function (string $period) use ($revenue, $maxValue): array {
            $revenueTotal = (float) $revenue->get($period, collect())->sum('revenue');
            $expenseTotal = (float) $revenue->get($period, collect())->sum('expenses');

            return [
                'period' => $period,
                'label' => Carbon::createFromFormat('Y-m', $period)->translatedFormat('M'),
                'revenue' => $revenueTotal,
                'expenses' => $expenseTotal,
                'profit' => $revenueTotal - $expenseTotal,
                'revenue_height' => (int) round($revenueTotal / $maxValue * 100),
                'expense_height' => (int) round($expenseTotal / $maxValue * 100),
            ];
        }, $periods);

        $latest = end($periods) ?: now()->format('Y-m');
        $latestOccupancy = $occupancy->get($latest, collect());
        $latestRevenue = $revenue->get($latest, collect());
        $latestReceivables = $receivables->get($latest, collect());

        $roomsTotal = (int) $latestOccupancy->sum('rooms_total');
        $roomsOccupied = (int) $latestOccupancy->sum('rooms_occupied');
        $revenueTotal = (float) $latestRevenue->sum('revenue');
        $profitTotal = (float) $latestRevenue->sum('profit');

        $this->kpi = [
            'okupansi' => ($roomsTotal > 0 ? (int) round($roomsOccupied / $roomsTotal * 100) : 0).'%',
            'okupansi_meta' => "{$roomsOccupied} dari {$roomsTotal} kamar terisi",
            'pemasukan' => 'Rp '.number_format($revenueTotal, 0, ',', '.'),
            'laba' => 'Rp '.number_format($profitTotal, 0, ',', '.'),
            'piutang' => 'Rp '.number_format((float) $latestReceivables->sum('outstanding'), 0, ',', '.'),
            'arpu' => 'Rp '.number_format($roomsOccupied > 0 ? $revenueTotal / $roomsOccupied : 0, 0, ',', '.'),
            'periode' => Carbon::createFromFormat('Y-m', $latest)->translatedFormat('F Y'),
        ];

        $this->properties = Property::query()
            ->whereIn('id', $propertyIds)
            ->get()
            ->map(function (Property $property) use ($latest): array {
                $occupancy = FactOccupancy::query()
                    ->where('property_id', $property->id)
                    ->where('period', $latest)
                    ->first();

                $revenue = FactRevenue::query()
                    ->where('property_id', $property->id)
                    ->where('period', $latest)
                    ->first();

                $receivable = FactReceivable::query()
                    ->where('property_id', $property->id)
                    ->where('period', $latest)
                    ->first();

                return [
                    'nama' => $property->nama,
                    'okupansi' => (int) round((float) ($occupancy?->occupancy_rate ?? 0)),
                    'pemasukan' => 'Rp '.number_format((float) ($revenue?->revenue ?? 0), 0, ',', '.'),
                    'piutang' => 'Rp '.number_format((float) ($receivable?->outstanding ?? 0), 0, ',', '.'),
                ];
            })
            ->all();
    }

    public function rebuild(): void
    {
        $mart = app(AnalyticsMart::class);

        foreach ($this->periods() as $period) {
            $mart->build($period);
        }

        $this->refreshData();

        Notification::make()
            ->title('Analytics mart diperbarui')
            ->body('Data enam bulan terakhir sudah dihitung ulang.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('rebuild')
                ->label('Hitung Ulang')
                ->icon('heroicon-o-arrow-path')
                ->action(fn () => $this->rebuild()),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function periods(): array
    {
        return collect(range(5, 0))
            ->map(fn (int $offset): string => now()->subMonths($offset)->format('Y-m'))
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function selectedPropertyIds(): array
    {
        $propertyId = $this->data['property_id'] ?? null;
        $allowed = Access::propertyIds();

        if ($propertyId === null) {
            return $allowed;
        }

        return array_values(array_intersect([(int) $propertyId], $allowed));
    }

    private function ensureFacts(): void
    {
        $periods = $this->periods();

        if (FactRevenue::query()->whereIn('period', $periods)->exists()) {
            return;
        }

        $mart = app(AnalyticsMart::class);

        foreach ($periods as $period) {
            $mart->build($period);
        }
    }
}
