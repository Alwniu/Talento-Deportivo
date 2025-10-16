<?php

namespace App\Console\Commands;

use App\Models\Evento;
use Illuminate\Console\Command;

class SheduleEventoEstatusUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'evento:estatus-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $eventos = Evento::where('fecha','<',now()->format('Y-m-d'))->where('estatus', '!=', false)->update(['estatus' => false]);

        // foreach ($eventos as $evento) {
        //     UpdateEventoEstatus::dispatch($evento->id);
        // }

        $this->info("Evento expirado {$eventos}");
    }
}
