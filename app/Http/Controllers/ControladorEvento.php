<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ControladorEvento extends Controller
{
    // AGREGAR EVENTOS
    public function crear(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route("inicio");
        }

        $validador = Validator::make(
            $request->only(["motivo", "lugar", "fecha", "hora"]),
            [
                "motivo" => "required|between:3,110",
                "lugar" => "required|between:3,110",
                "fecha" => "required",
                "hora" => "required"
            ],
            [
                "motivo.required" => "El campo motivo es obligatorio.",
                "motivo.between" => "El campo motivo debe tener entre :min y :max caracteres.",
                
                "lugar.required" => "El campo lugar es obligatorio.",
                "lugar.between" => "El campo lugar debe tener entre :min y :max caracteres.",

                "fecha.required" => "El campo fecha es obligatorio.",

                "hora.required" => "El campo fecha es obligatorio.",

            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $camposValidados = $validador->validated();

        $eventos = new Evento();

        $eventos->motivo = $camposValidados['motivo'];
        $eventos->lugar = $camposValidados['lugar'];
        $eventos->fecha = $camposValidados['fecha'];
        $eventos->hora = $camposValidados['hora'];

        $eventos->save();
        return redirect()->route("evento-dash")->with('success', '¡El evento fue agregado correctamente!');
    }

    public function eliminarEvento(Request $request)
    {
        $eventos = Evento::Find($request->evento);
        if ($eventos === null) {
            // ? publicacion no encontrada en la BBDD
            return redirect("/dashboard", 303)->withErrors([
                "eventos" => "Ocurrió un error al intentar eliminar el evento."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para eliminar este evento."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $eventos->estatus = false;
        
        $eventos->save(); // cargamos usuarie a la BBDD

        return redirect("/dashboard", 302)->with([
            "success" => "¡El evento fue eliminado correctamente!"
        ]); // 302: Found
    }

    public function vistaEditarEvento($id)
    {
        $evento = Evento::where("id", $id)
            ->where("estatus", 1)
            ->first();

        if ($evento === null) {
            // ? publicacion no encontrada en la BBDD
            return abort(404);
        }

        return view("dashboard.pages.editar-evento", [
            "evento" => $evento,
        ]);
    }

    public function editarEvento(Request $request, $id)
    {

        if (!Auth::check()) {
            return redirect()->back();
        }

        $validador = Validator::make(
            $request->only(["motivo", "lugar", "fecha", "hora"]),
            [
                "motivo" => "required|between:3,110",
                "lugar" => "required|between:3,110",
                "fecha" => "required",
                "hora" => "required"
            ],
            [
                "motivo.required" => "El campo motivo es obligatorio.",
                "motivo.between" => "El campo motivo debe tener entre :min y :max caracteres.",
                
                "lugar.required" => "El campo lugar es obligatorio.",
                "lugar.between" => "El campo lugar debe tener entre :min y :max caracteres.",

                "fecha.required" => "El campo fecha es obligatorio.",

                "hora.required" => "El campo fecha es obligatorio.",

            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $evento = Evento::Find($id);
        if ($evento === null) {
            // ? evento no encontrada en la BBDD
            return back(303)->withErrors([
                "evento" => "Ocurrió un error al intentar editar la publicación."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $evento->motivo = $camposValidados['motivo'];
        $evento->lugar = $camposValidados['lugar'];
        $evento->fecha = $camposValidados['fecha'];
        $evento->hora = $camposValidados['hora'];

        $evento->save(); // cargamos usuarie a la BBDD

        // return redirect("/publicaciones/" . $publicacion->id, 302); // 302: Found
        return redirect()->route("dashboard")->with('success', '¡El evento fue editado correctamente!'); // 302: Found
    }
}
