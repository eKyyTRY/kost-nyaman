<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\FactOccupancy;
use App\Models\FactReceivable;
use App\Models\FactRevenue;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Support\Carbon;

final class AnalyticsMart
{
    /**
     * Bangun ulang tabel ringkasan untuk satu periode.
     */
    public function build(?string $period = null): int
    {
        $period ??= now()->format('Y-m');
        $date = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        $computedAt = now();
        $count = 0;

        Property::query()->select('id')->each(function (Property $property) use ($period, $date, $computedAt, &$count): void {
            $rooms = Room::query()->where('property_id', $property->id);
            $roomsTotal = (clone $rooms)->count();
            $roomsOccupied = (clone $rooms)->where('status', 'terisi')->count();

            $paymentBase = Payment::query()
                ->where('periode', $period)
                ->whereHas('contract', fn ($query) => $query->where('property_id', $property->id));

            $revenue = (float) (clone $paymentBase)
                ->where('status', 'lunas')
                ->selectRaw('COALESCE(SUM(nominal + denda), 0) as total')
                ->value('total');

            $billed = (float) (clone $paymentBase)
                ->where('status', '!=', 'batal')
                ->selectRaw('COALESCE(SUM(nominal + denda), 0) as total')
                ->value('total');

            $expenses = (float) Expense::query()
                ->where('property_id', $property->id)
                ->whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->sum('nominal');

            FactOccupancy::updateOrCreate(
                ['property_id' => $property->id, 'period' => $period],
                [
                    'rooms_total' => $roomsTotal,
                    'rooms_occupied' => $roomsOccupied,
                    'occupancy_rate' => $roomsTotal > 0 ? round($roomsOccupied / $roomsTotal * 100, 2) : 0,
                    'computed_at' => $computedAt,
                ],
            );

            FactRevenue::updateOrCreate(
                ['property_id' => $property->id, 'period' => $period],
                [
                    'revenue' => $revenue,
                    'expenses' => $expenses,
                    'profit' => $revenue - $expenses,
                    'computed_at' => $computedAt,
                ],
            );

            FactReceivable::updateOrCreate(
                ['property_id' => $property->id, 'period' => $period],
                [
                    'billed' => $billed,
                    'paid' => $revenue,
                    'outstanding' => max(0, $billed - $revenue),
                    'computed_at' => $computedAt,
                ],
            );

            $count++;
        });

        return $count;
    }
}
