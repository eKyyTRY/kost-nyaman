<?php

namespace App\Filament\Pages;

use App\Models\Property;
use App\Models\TwinScenario;
use App\Services\DigitalTwin;
use App\Support\Access;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use UnitEnum;

class SimulasiTwin extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube-transparent';

    protected static ?string $navigationLabel = 'Digital Twin';

    protected static ?string $title = 'Simulasi digital twin';

    protected static UnitEnum|string|null $navigationGroup = 'Data & Analitik';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.simulasi-twin';

    public ?array $data = [];

    /** @var array<string, mixed>|null */
    public ?array $results = null;

    public string $scenarioName = '';

    /** @var array<int, array{id: int, nama: string, properti: string, laba: string, dibuat: string}> */
    public array $recent = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public function mount(): void
    {
        $firstProperty = Property::query()
            ->whereIn('id', Access::propertyIds())
            ->orderBy('nama')
            ->first();

        $this->form->fill([
            'property_id' => $firstProperty?->id,
            'name' => 'Skenario '.now()->format('d M Y'),
            'rent_change_percent' => 0,
            'add_rooms' => 0,
            'occupancy_target' => null,
        ]);

        $this->loadRecent();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('Properti')
                    ->options(fn (): array => Property::query()
                        ->whereIn('id', Access::propertyIds())
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                        ->all())
                    ->required(),
                TextInput::make('name')
                    ->label('Nama skenario')
                    ->required()
                    ->maxLength(120),
                TextInput::make('rent_change_percent')
                    ->label('Perubahan harga sewa')
                    ->numeric()
                    ->default(0)
                    ->minValue(-50)
                    ->maxValue(100)
                    ->suffix('%')
                    ->helperText('Gunakan angka negatif untuk penurunan harga.'),
                TextInput::make('add_rooms')
                    ->label('Tambah kamar')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(100)
                    ->helperText('Biaya operasional kamar baru diasumsikan 15% dari harga sewa.'),
                TextInput::make('occupancy_target')
                    ->label('Target okupansi')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->placeholder('Kosongkan = okupansi saat ini')
                    ->helperText('Berapa persen kamar yang diasumsikan terisi.'),
            ])
            ->statePath('data');
    }

    public function simulate(): void
    {
        $data = $this->form->getState();

        $property = Property::query()
            ->whereIn('id', Access::propertyIds())
            ->find($data['property_id'] ?? null);

        if ($property === null) {
            Notification::make()
                ->title('Properti tidak ditemukan')
                ->body('Pilih properti yang Anda kelola.')
                ->danger()
                ->send();

            return;
        }

        $assumptions = [
            'rent_change_percent' => $data['rent_change_percent'] ?? 0,
            'add_rooms' => $data['add_rooms'] ?? 0,
            'occupancy_target' => $data['occupancy_target'] ?? null,
        ];

        $this->results = app(DigitalTwin::class)->simulate($property, $assumptions);
        $this->scenarioName = (string) ($data['name'] ?? 'Skenario');

        TwinScenario::create([
            'property_id' => $property->id,
            'created_by' => auth()->id(),
            'name' => $this->scenarioName,
            'assumptions' => $this->results['assumptions'],
            'results' => $this->results,
        ]);

        $this->loadRecent();

        Notification::make()
            ->title('Skenario disimpan')
            ->body('Proyeksi 12 bulan sudah dihitung dan disimpan.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('simulate')
                ->label('Jalankan Simulasi')
                ->icon('heroicon-o-play')
                ->action(fn () => $this->simulate()),
        ];
    }

    private function loadRecent(): void
    {
        $this->recent = TwinScenario::query()
            ->with('property')
            ->whereIn('property_id', Access::propertyIds())
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (TwinScenario $scenario): array => [
                'id' => $scenario->id,
                'nama' => $scenario->name,
                'properti' => $scenario->property?->nama ?? '—',
                'laba' => 'Rp '.number_format((float) ($scenario->results['summary']['profit_total'] ?? 0), 0, ',', '.'),
                'dibuat' => Carbon::parse($scenario->created_at)->format('d M Y H:i'),
            ])
            ->all();
    }
}
