<?php

namespace App\Jobs;

use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateEventoEstatus
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $eventoId;
    /**
     * Create a new job instance.
     */
    public function __construct($eventoId)
    {
        $this->eventoId = $eventoId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $evento = Evento::find($this->eventoId);

        if ($evento && Carbon::now()->greaterThan($evento->fecha)) {
            $evento->estatus = false;
            $evento->save();
        }
    }
}
