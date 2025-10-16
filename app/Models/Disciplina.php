<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    use HasFactory;

    protected $table = 'disciplinas';
    

    protected $fillable = [
        'nombre',
        'descripcion',
        'estatus'
    ];

    protected function nombre(): Attribute
    {
        return Attribute::make(
            set: function($nombre){
                return strtolower($nombre);
            }
        );
    }

    public function publicacion()
    {
        // RELACION MUCHOS A MUCHOS
        return $this->belongsToMany(Publicacion::class, 'disciplinas_publicaciones', 'disciplina_id', 'publicacion_id')->using(DisciplinaPublicacion::class);
    }
}
