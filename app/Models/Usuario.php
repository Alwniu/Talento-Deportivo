<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = 'usuarios';

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'contraseña',
        'rol',
        'estatus'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'contraseña',
    ];

    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contraseña' => 'hashed',
            'rol' => 'boolean',
        ];
    }

    protected function nombre(): Attribute
    {
        return Attribute::make(
            set: function($nombre){
                return strtolower($nombre);
            }
        );
    }
    protected function apellido(): Attribute
    {
        return Attribute::make(
            set: function($apellido){
                return strtolower($apellido);
            }
        );
    }

    public function comentario()
    {
        // RELACION UNO A MUCHOS
        return $this->hasMany(Comentario::class, 'usuario_id', 'id');
    }
}
