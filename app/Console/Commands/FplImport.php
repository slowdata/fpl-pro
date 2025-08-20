<?php

namespace App\Console\Commands;

use App\Repositories\FplApiRepository;
use App\Services\FplImportService;
use Illuminate\Console\Command;

class FplImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fpl:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa bootstrap e fixtures para a BD';

    /**
     * Execute the console command.
     */
    public function handle(FplApiRepository $api, FplImportService $import)
    {
        $this->info('Fetching FPL…');
        $bootstrap = $api->bootstrap();
        $fixtures  = $api->fixtures();

        $this->info('Importing…');
        $import->import($bootstrap, $fixtures);

        $this->info('Done!');
    }
}
