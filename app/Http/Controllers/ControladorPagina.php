<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Link;
use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControladorPagina extends Controller
{
    public function inicio()
    {
        return view("pages.inicio");
    }

    public function registrar()
    {
        if (Auth::check()) {
            return redirect()->route('inicio');
        }
        return view("pages.registro");
    }

    public function resenaHistorica()
    {
        return view("pages.resena-historica");
    }

    public function simbolosInst()
    {
        return view("pages.simbolos-institucionales");
    }

    public function misionVision()
    {
        return view("pages.mision-vision");
    }

    public function contactanos()
    {
        return view("pages.contactanos");
    }

    public function link(Request $request)
    {
        $links = Link::query()->where('estatus', 1);
        $links = $links->get();
        return view("pages.link", [
            "links" => $links
        ]);
    }

    public function editarPerfil()
    {

        if (Auth::guest()) {
            //? usuarie no autenticade, no puede editar
            return redirect("/", 303)->withErrors([
            "autenticacion" => "Para poder editar tu cuenta primero es necesario iniciar sesión."
            ]); // 303: See Other
        }

        //* usuarie autenticade, devolviendo informacion de usuarie
        $usuarios = Usuario::find(Auth::id());

        return view("pages.editar-perfil", [
            "usuarios" => $usuarios
        ]);
    }
}
