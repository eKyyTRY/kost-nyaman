<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Expense;
use App\Models\Property;
use App\Models\Room;

final class DigitalTwin
{
    /**
     * Simulasi what-if deterministik untuk 12 bulan ke depan.
     *
     * @param  array{rent_change_percent?: float|int|string|null, add_rooms?: int|string|null, occupancy_target?: float|int|string|null}  $assumptions
     * @return array<string, mixed>
     */
    public function simulate(Property $property, array $assumptions): array
    {
        $roomsTotal = Room::query()->where('property_id', $property->id)->count();
        $roomsOccupied = Room::query()
            ->where('property_id', $property->id)
            ->where('status', 'terisi')
            ->count();

        $averageRent = (float) Contract::query()
            ->where('property_id', $property->id)
            ->where('status', 'aktif')
            ->avg('harga_sewa');

        if ($averageRent <= 0) {
            $averageRent = (float) Room::query()
                ->where('property_id', $property->id)
                ->avg('harga');
        }

        $monthlyExpense = (float) Expense::query()
            ->where('property_id', $property->id)
            ->where('tanggal', '>=', now()->subMonths(3)->startOfMonth())
            ->sum('nominal') / 3;

        $currentOccupancy = $roomsTotal > 0
            ? $roomsOccupied / $roomsTotal * 100
            : 0;

        $rentChange = max(-50, min(100, (float) ($assumptions['rent_change_percent'] ?? 0))) / 100;
        $addRooms = max(0, min(100, (int) ($assumptions['add_rooms'] ?? 0)));
        $occupancyTarget = $assumptions['occupancy_target'] ?? null;

        $occupancyTarget = ($occupancyTarget === null || $occupancyTarget === '')
            ? $currentOccupancy
            : max(0, min(100, (float) $occupancyTarget));

        $roomsAfter = $roomsTotal + $addRooms;
        $occupiedAfter = (int) round($roomsAfter * $occupancyTarget / 100);

        $monthlyRevenue = $occupiedAfter * $averageRent * (1 + $rentChange);
        $monthlyExpense += $addRooms * $averageRent * 0.15;

        $projection = [];

        for ($month = 1; $month <= 12; $month++) {
            $projection[] = [
                'period' => now()->addMonthsNoOverflow($month)->format('Y-m'),
                'revenue' => round($monthlyRevenue, 2),
                'expenses' => round($monthlyExpense, 2),
                'profit' => round($monthlyRevenue - $monthlyExpense, 2),
            ];
        }

        $revenueTotal = array_sum(array_column($projection, 'revenue'));
        $expenseTotal = array_sum(array_column($projection, 'expenses'));

        return [
            'assumptions' => [
                'rent_change_percent' => round($rentChange * 100, 2),
                'add_rooms' => $addRooms,
                'occupancy_target' => round($occupancyTarget, 2),
            ],
            'baseline' => [
                'rooms_total' => $roomsTotal,
                'rooms_occupied' => $roomsOccupied,
                'occupancy_rate' => round($currentOccupancy, 2),
                'average_rent' => round($averageRent, 2),
                'monthly_expense' => round($monthlyExpense, 2),
            ],
            'summary' => [
                'rooms_after' => $roomsAfter,
                'occupied_after' => $occupiedAfter,
                'monthly_revenue' => round($monthlyRevenue, 2),
                'monthly_expense' => round($monthlyExpense, 2),
                'monthly_profit' => round($monthlyRevenue - $monthlyExpense, 2),
                'revenue_total' => round($revenueTotal, 2),
                'expense_total' => round($expenseTotal, 2),
                'profit_total' => round($revenueTotal - $expenseTotal, 2),
            ],
            'projection' => $projection,
        ];
    }
}
