<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use App\Models\Evento;
use App\Models\Publicacion;
use App\Models\Usuario;
use App\Models\Visita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControladorPaginaDashboard extends Controller
{
    public function inicioDashboard()
    {

        if (!Auth::check()) {
            return redirect()->route('inicio');
        }

        $totalVisitas = Visita::count();

        $count_U = Usuario::get()->where('estatus', 1)->count();
        $publicaciones = Publicacion::get()->where('estatus', 1);        
        $eventos = Evento::get()->where('estatus', 1);
        $disciplinas = Disciplina::get();

        return view("dashboard.pages.dashboard", [
            "publicaciones" => $publicaciones,
            "eventos" => $eventos,
            "disciplinas" => $disciplinas,
            "totalVisitas" => $totalVisitas,
            "count_U" => $count_U,
        ]);
    }

    // Mostrar tabla Usuarios
    public function usuarioDashboard()
    {        
        if (!Auth::check()) {
            return redirect()->route('inicio');
        }

        if (Auth::user()->rol == 1) {
            $data['getRecord'] = Usuario::query()->where('estatus', 1)->orderBy('id', 'asc')->paginate(10);
            
            return view("dashboard.pages.user", $data);
        } else {
            return redirect()->back();
        }
    }

    public function publicacionDashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('inicio');
        }

        if (Auth::user()->rol == 1) {
            $disciplinas = Disciplina::All()->where('estatus', 1);
            
            return view("dashboard.pages.publicacion", [
                "disciplinas" => $disciplinas
            ]);
        } else {
            return redirect()->back();
        }
    }

    public function eventoDashboard()
    {

        if (!Auth::check()) {
            return redirect(route('inicio'));
        }

        if (Auth::user()->rol == 1) {
            return view("dashboard.pages.evento");
        } else {
            return redirect()->back();
        }
    }

    public function disciplinaDashboard()
    {
        if (!Auth::check()) {
            return redirect(route('inicio'));
        }

        if (Auth::user()->rol == 1) {
            return view("dashboard.pages.disciplina");
        } else {
            return redirect()->back();
        }
    }

    public function linkDashboard()
    {
        if (!Auth::check()) {
            return redirect(route('inicio'));
        }

        if (Auth::user()->rol == 1) {
            return view("dashboard.pages.link");
        } else {
            return redirect()->back();
        }
    }
}
