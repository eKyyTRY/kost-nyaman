<?php

namespace App\Console\Commands;

use App\Services\AnalyticsMart;
use Illuminate\Console\Command;

class BuildAnalyticsMart extends Command
{
    protected $signature = 'analytics:build {period? : Periode dalam format YYYY-MM}';

    protected $description = 'Bangun ulang tabel analytics mart untuk satu periode';

    public function handle(AnalyticsMart $mart): int
    {
        $period = $this->argument('period') ?? now()->format('Y-m');

        $count = $mart->build($period);

        $this->info("Analytics mart periode {$period} selesai untuk {$count} properti.");

        return self::SUCCESS;
    }
}
