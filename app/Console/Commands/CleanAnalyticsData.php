<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DataRetentionService;

class CleanAnalyticsData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'analytics:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les anciennes données analytics selon RGPD';

    /**
     * Execute the console command.
     */
    public function handle(DataRetentionService $retentionService)
    {
        $this->info('Nettoyage des données...');
        $retentionService->purgeOldData();
        $retentionService->anonymizeData();
        $this->info('Terminé!');
    }
}
