<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        $usuario = new Usuario();

        $usuario->nombre= 'admin';
        $usuario->apellido= 'admin';
        $usuario->email= 'talentodeportivo680@gmail.com';
        $usuario->contraseña= bcrypt('Jesus2022*');
        $usuario->rol= 1;

        $usuario->save();
    }
}
