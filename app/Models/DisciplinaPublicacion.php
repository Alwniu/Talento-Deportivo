<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DisciplinaPublicacion extends Pivot
{
    protected $table = "disciplinas_publicaciones";
    public $timestamps = false;
}
