<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory;

    protected $table = 'publicaciones';

    protected $fillable = [
        'titulo',
        'cuerpo',
        'imagen',
        'estatus',
    ];

    public function disciplina()
    {
        // RELACION MUCHOS A MUCHOS
        return $this->belongsToMany(Disciplina::class, 'disciplinas_publicaciones', 'publicacion_id', 'disciplina_id')->using(DisciplinaPublicacion::class);
    }

    public function comentario()
    {
        // RELACION UNO A MUCHOS
        return $this->hasMany(Comentario::class, 'publicacion_id', 'id');
    }
}
