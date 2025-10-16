<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;

    protected $table = 'comentarios';

    protected $fillable = [
        'cuerpo',
        'estatus',
    ];

    public function publicacion()
    {
        // RELACION UNO A MUCHOS
        return $this->belongsTo(Publicacion::class, 'publicacion_id', 'id');
    }

    public function usuario()
    {
        // RELACION UNO A MUCHOS
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id');
    }
}
