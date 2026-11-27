<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    return $this->exportCsv();
                }),
            CreateAction::make(),
        ];
    }

    protected function exportCsv(): StreamedResponse
    {
        $payments = Payment::with('penghuni')->get();

        $fileName = 'laporan-pembayaran-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Penghuni', 'Periode', 'Nominal', 'Tanggal Pembayaran', 'Status']);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->penghuni->nama ?? '-',
                    $payment->periode,
                    $payment->nominal,
                    $payment->tanggal_pembayaran,
                    $payment->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}