<?php

namespace App\Filament;

use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Repair;
use App\Models\Room;
use App\Models\User;
use App\Support\Access;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.dashboard';

    public string $role = 'admin';

    public string $firstName = '';

    public string $greeting = '';

    /**
     * @var array<int, array{label: string, value: string, meta: string, icon: string, tone: string}>
     */
    public array $stats = [];

    /**
     * @var array<int, array{label: string, masuk: int, keluar: int, masuk_height: int, keluar_height: int}>
     */
    public array $chart = [];

    /**
     * @var array<int, array{nama: string, kamar: int, terisi: int, okupansi: int, pemasukan: string}>
     */
    public array $properties = [];

    /**
     * @var array<int, array{nama: string, kamar: string, nominal: string, jatuh_tempo: string, status: string}>
     */
    public array $unpaid = [];

    /**
     * @var array<int, array{nama: string, email: string, properti: int, bergabung: string}>
     */
    public array $owners = [];

    /**
     * @var array<int, array{nama: string, kota: string, kamar: int}>
     */
    public array $orphanProperties = [];

    public function mount(): void
    {
        $user = auth()->user();

        $this->role = $user->isOwner() ? 'owner' : 'admin';
        $this->firstName = explode(' ', trim($user->name))[0];
        $this->greeting = match (true) {
            now()->hour < 11 => 'pagi',
            now()->hour < 15 => 'siang',
            now()->hour < 19 => 'sore',
            default => 'malam',
        };

        if ($this->role === 'owner') {
            $this->buildOwnerDashboard();
        } else {
            $this->buildAdminDashboard();
        }
    }

    private function buildOwnerDashboard(): void
    {
        $propertyIds = Access::propertyIds();
        $bulanIni = now()->format('Y-m');

        $totalKamar = Room::whereIn('property_id', $propertyIds)->count();
        $kamarTerisi = Room::whereIn('property_id', $propertyIds)->where('status', 'terisi')->count();
        $okupansi = $totalKamar > 0 ? (int) round(($kamarTerisi / $totalKamar) * 100) : 0;

        $piutangQuery = Payment::where('periode', $bulanIni)
            ->whereIn('status', ['belum_lunas', 'terlambat'])
            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds));

        $piutang = (clone $piutangQuery)->sum('nominal');
        $jumlahPiutang = (clone $piutangQuery)->count();

        $pemasukan = Payment::where('periode', $bulanIni)
            ->where('status', 'lunas')
            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
            ->sum('nominal');

        $pengeluaran = Expense::whereIn('property_id', $propertyIds)
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nominal');

        $laba = $pemasukan - $pengeluaran;

        $this->stats = [
            [
                'label' => 'Okupansi',
                'value' => $okupansi.'%',
                'meta' => "{$kamarTerisi} dari {$totalKamar} kamar terisi",
                'icon' => 'home',
                'tone' => 'light',
            ],
            [
                'label' => 'Pemasukan bulan ini',
                'value' => 'Rp '.number_format($pemasukan, 0, ',', '.'),
                'meta' => 'Pengeluaran Rp '.number_format($pengeluaran, 0, ',', '.'),
                'icon' => 'in',
                'tone' => 'light',
            ],
            [
                'label' => 'Piutang',
                'value' => 'Rp '.number_format($piutang, 0, ',', '.'),
                'meta' => "{$jumlahPiutang} tagihan belum lunas",
                'icon' => 'clock',
                'tone' => 'light',
            ],
            [
                'label' => 'Laba bersih',
                'value' => 'Rp '.number_format($laba, 0, ',', '.'),
                'meta' => $laba >= 0 ? 'Bulan berjalan masih positif' : 'Bulan berjalan minus',
                'icon' => 'chart',
                'tone' => 'dark',
            ],
        ];

        $this->chart = $this->buildChart($propertyIds);
        $this->properties = $this->buildProperties($propertyIds, $bulanIni);
        $this->unpaid = $this->buildUnpaid($propertyIds);
    }

    private function buildAdminDashboard(): void
    {
        $totalOwners = User::where('role', 'owner')->count();
        $newOwners = User::where('role', 'owner')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $totalProperties = Property::count();
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'terisi')->count();
        $orphanCount = Property::doesntHave('users')->count();
        $okupansi = $totalRooms > 0 ? (int) round(($occupiedRooms / $totalRooms) * 100) : 0;

        $this->stats = [
            [
                'label' => 'Pemilik kost',
                'value' => (string) $totalOwners,
                'meta' => $newOwners > 0 ? "+{$newOwners} bergabung bulan ini" : 'Belum ada yang baru bulan ini',
                'icon' => 'users',
                'tone' => 'light',
            ],
            [
                'label' => 'Properti terdaftar',
                'value' => (string) $totalProperties,
                'meta' => 'Dari seluruh pemilik',
                'icon' => 'home',
                'tone' => 'light',
            ],
            [
                'label' => 'Kamar terdaftar',
                'value' => (string) $totalRooms,
                'meta' => "{$okupansi}% terisi di seluruh properti",
                'icon' => 'key',
                'tone' => 'light',
            ],
            [
                'label' => 'Properti tanpa pemilik',
                'value' => (string) $orphanCount,
                'meta' => $orphanCount > 0 ? 'Perlu ditautkan ke akun pemilik' : 'Semua properti sudah bertaut',
                'icon' => 'bolt',
                'tone' => 'dark',
            ],
        ];

        $this->owners = User::query()
            ->where('role', 'owner')
            ->withCount('properties')
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (User $owner): array => [
                'nama' => $owner->name,
                'email' => $owner->email,
                'properti' => $owner->properties_count,
                'bergabung' => $owner->created_at?->translatedFormat('d M Y') ?? '-',
            ])
            ->all();

        $this->orphanProperties = Property::query()
            ->doesntHave('users')
            ->withCount('rooms')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn (Property $property): array => [
                'nama' => $property->nama,
                'kota' => $property->kota ?? 'Kota belum diisi',
                'kamar' => $property->rooms_count,
            ])
            ->all();
    }

    public function getHeading(): string | Htmlable | null
    {
        return null;
    }

    public function getSubheading(): string | Htmlable | null
    {
        return null;
    }

    /**
     * @param  array<int>  $propertyIds
     * @return array<int, array{label: string, masuk: int, keluar: int, masuk_height: int, keluar_height: int}>
     */
    private function buildChart(array $propertyIds): array
    {
        $months = [];
        $max = 1;

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $periode = $month->format('Y-m');

            $masuk = (int) Payment::where('periode', $periode)
                ->where('status', 'lunas')
                ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
                ->sum('nominal');

            $keluar = (int) Expense::whereIn('property_id', $propertyIds)
                ->whereYear('tanggal', $month->year)
                ->whereMonth('tanggal', $month->month)
                ->sum('nominal');

            $max = max($max, $masuk, $keluar);

            $months[] = [
                'label' => $month->translatedFormat('M'),
                'masuk' => $masuk,
                'keluar' => $keluar,
            ];
        }

        return array_map(fn (array $month): array => [
            ...$month,
            'masuk_height' => (int) round(($month['masuk'] / $max) * 100),
            'keluar_height' => (int) round(($month['keluar'] / $max) * 100),
        ], $months);
    }

    /**
     * @param  array<int>  $propertyIds
     * @return array<int, array{nama: string, kamar: int, terisi: int, okupansi: int, pemasukan: string}>
     */
    private function buildProperties(array $propertyIds, string $periode): array
    {
        return Property::query()
            ->whereIn('id', $propertyIds)
            ->withCount('rooms')
            ->get()
            ->map(function (Property $property) use ($periode): array {
                $terisi = $property->rooms()->where('status', 'terisi')->count();

                $pemasukan = Payment::where('periode', $periode)
                    ->where('status', 'lunas')
                    ->whereHas('contract', fn ($query) => $query->where('property_id', $property->id))
                    ->sum('nominal');

                return [
                    'nama' => $property->nama,
                    'kamar' => $property->rooms_count,
                    'terisi' => $terisi,
                    'okupansi' => $property->rooms_count > 0
                        ? (int) round(($terisi / $property->rooms_count) * 100)
                        : 0,
                    'pemasukan' => 'Rp '.number_format($pemasukan, 0, ',', '.'),
                ];
            })
            ->all();
    }

    /**
     * @param  array<int>  $propertyIds
     * @return array<int, array{nama: string, kamar: string, nominal: string, jatuh_tempo: string, status: string}>
     */
    private function buildUnpaid(array $propertyIds): array
    {
        return Payment::query()
            ->with(['contract.penghuni', 'contract.room'])
            ->whereIn('status', ['belum_lunas', 'terlambat'])
            ->whereHas('contract', fn ($query) => $query->whereIn('property_id', $propertyIds))
            ->orderByRaw('jatuh_tempo is null')
            ->orderBy('jatuh_tempo')
            ->limit(6)
            ->get()
            ->map(fn (Payment $payment): array => [
                'nama' => $payment->contract?->penghuni?->nama ?? 'Penghuni',
                'kamar' => $payment->contract?->room?->nomor_kamar ?? '-',
                'nominal' => 'Rp '.number_format((float) $payment->nominal, 0, ',', '.'),
                'jatuh_tempo' => $payment->jatuh_tempo
                    ? $payment->jatuh_tempo->translatedFormat('d M Y')
                    : 'Tanpa jatuh tempo',
                'status' => $payment->status === 'terlambat' ? 'Terlambat' : 'Belum lunas',
            ])
            ->all();
    }

    public function icon(string $name): string
    {
        return match ($name) {
            'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20V8l8-4 8 4v12M8 20v-6h8v6"/></svg>',
            'in' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0-4-4m4 4 4-4M5 5h14"/></svg>',
            'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 8v4l3 2"/></svg>',
            'chart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15v-3m4 3V8m4 7v-5"/></svg>',
            'key' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a4 4 0 1 0-3.5 3.97L7 15.5V18h2.5l.5-2h2l.5-2h2l.5-2.03A4 4 0 0 0 15 7Z"/></svg>',
            'bolt' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m13 3-8 11h6l-1 7 8-11h-6l1-7Z"/></svg>',
            'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9.5 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm10.5 9v-1a4 4 0 0 0-3-3.87M15.5 4.13a3 3 0 0 1 0 5.74"/></svg>',
            default => '',
        };
    }
}
