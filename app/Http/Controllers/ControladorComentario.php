<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Publicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ControladorComentario extends Controller
{
    public function publicarComentario(Request $request)
    {
        $validador = Validator::make(
            $request->only(["cuerpo", "id"]),
            [
                "id" => "required|numeric",
                "cuerpo" => "required|max:200"
            ],
            [
                "id.required" => "Ocurrió un error al intentar publicar el comentario.",
                "id.numeric" => "Ocurrió un error al intentar publicar el comentario.",
                "cuerpo.required" => "El cuerpo del comentario es obligatorio.",
                "cuerpo.max" => "El comentario no puede ser mayor de :max caracteres."
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        // * campos validos
        $camposValidados = $validador->validated();

        if (Auth::guest()) {
            // ? usuarie no autenticade, no puede publicar comentario
            $validador->errors()->add(
                "comentario",
                "Para publicar un comentario es necesario iniciar sesión."
            );
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        if (Publicacion::find($camposValidados["id"]) === null) {
            // ? publicacion inexistente
            $validador->errors()->add(
                "comentario",
                "Ocurrió un error al intentar publicar el comentario."
            );
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        // * campos validados y usuarie autenticade

        $comentarioCreado = new Comentario();
        $comentarioCreado->cuerpo = $camposValidados["cuerpo"];
        $comentarioCreado->publicacion_id = $camposValidados["id"];
        $comentarioCreado->usuario_id = Auth::id();
        $comentarioCreado->save(); // cargamos usuarie a la BBDD

        return redirect("/publicaciones/" . $camposValidados["id"], 302)->with('success', '¡El comentario fue agredado correctamente!'); // 302: Found
    }

    public function vistaEditarComentario($id)
    {
        $comentario = Comentario::Find($id);

        if (Auth::check()) {
            if (Auth::user()->id == $comentario->usuario_id) {
                if ($comentario === null) {
                    // ? comentario no encontrada en la BBDD
                    return abort(404);
                }
        
                return view("pages.editar-comentario", [
                    "comentarios" => $comentario
                ]);
            } else {
                return back(303)->withErrors([
                    "comentario" => "Usted no ha creado este comenario."
                ])->withInput(); // 303: See Other
            }
        } else {
            return redirect('publicaciones')->withErrors([
                "comentario" => "Inicie sesión."
            ])->withInput(); // 303: See Other
        }
    }

    public function editarComentario(Request $request, $id)
    {

        if (!Auth::check()) {
            return redirect()->back();
        }

        $publicacion = Publicacion::query()->where('comentario', 1);

        $validador = Validator::make(
            $request->only(["cuerpo"]),
            [
                "cuerpo" => "required|max:200"
            ],
            [
                "cuerpo.required" => "El cuerpo del comentario es obligatorio.",
                "cuerpo.max" => "El comentario no puede ser mayor de :max caracteres."
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $comentario = Comentario::Find($id);
        if ($comentario === null) {
            // ? publicacion no encontrada en la BBDD
            return back(303)->withErrors([
                "comentario" => "Ocurrió un error al intentar editar el comentario."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $comentario->cuerpo = $camposValidados["cuerpo"];

        $comentario->save(); // cargamos usuarie a la BBDD

        // return redirect("/publicaciones/" . $publicacion->id, 302); // 302: Found
        return redirect("/publicaciones/" . $comentario->publicacion_id, 302)->with('success', '¡El comentario fue editado correctamente!'); // 302: Found
    }

    public function eliminarComentario(Request $request)
    {
        $comentario = Comentario::Find($request->comentario);
        if ($comentario === null) {
            // ? publicacion no encontrada en la BBDD
            return back(303)->withErrors([
                "publicacion" => "Ocurrió un error al intentar eliminar el comentario."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para eliminar este comentario."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $comentario->estatus = false;
        $comentario->save(); // cargamos usuarie a la BBDD

        return back(302)->with([
            "success" => "¡El comentario fue eliminado correctamente.!"
        ]); // 302: Found
    }
}
