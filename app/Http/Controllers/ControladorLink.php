<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ControladorLink extends Controller
{
    // AGREGAR LINKS
    public function crear(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route("inicio");
        }

        $validador = Validator::make(
            $request->only(["nombre", "url"]),
            [
                "nombre" => "required|between:3,250",
                "url" => "required|between:3,250"
            ],
            [
                "nombre.required" => "El campo nombre es obligatorio.",
                "nombre.between" => "El campo nombre debe tener entre :min y :max caracteres.",

                "url.required" => "El campo URL es obligatorio.",
                "url.between" => "El campo URL debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $camposValidados = $validador->validated();

        $enlaces = new Link();

        $enlaces->nombre = $camposValidados['nombre'];
        $enlaces->url = $camposValidados['url'];

        $enlaces->save();
        return redirect()->route("enlace-dash")->with('success', '¡El enlace fue agregado correctamente!');
    }

    public function vistaEditarLink($id)
    {
        $link = Link::Find($id);

        if (Auth::check()) {
            if (Auth::user()->rol == true) {
                if ($link === null) {
                    // ? comentario no encontrada en la BBDD
                    return abort(404);
                }
        
                return view("dashboard.pages.editar-link", [
                    "link" => $link
                ]);
            } else {
                return back(303)->withErrors([
                    "comentario" => "No tiene permiso para editar el Enlace."
                ])->withInput(); // 303: See Other
            }
        } else {
            return redirect('enlaces')->withErrors([
                "comentario" => "Inicie sesión."
            ])->withInput(); // 303: See Other
        }
    }

    public function editarLink(Request $request, $id)
    {

        if (!Auth::check()) {
            return redirect()->back();
        }

        $validador = Validator::make(
            $request->only(["nombre", "url"]),
            [
                "nombre" => "required|between:3,250",
                "url" => "required|between:3,250"
            ],
            [
                "nombre.required" => "El campo nombre es obligatorio.",
                "nombre.between" => "El campo nombre debe tener entre :min y :max caracteres.",

                "url.required" => "El campo URL es obligatorio.",
                "url.between" => "El campo URL debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $camposValidados = $validador->validated();

        $link = Link::Find($id);
        if ($link === null) {
            // ? publicacion no encontrada en la BBDD
            return back(303)->withErrors([
                "link" => "Ocurrió un error al intentar editar el enlace."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $link->nombre = $camposValidados["nombre"];
        $link->url = $camposValidados["url"];

        $link->save(); // cargamos usuarie a la BBDD

        // return redirect("/publicaciones/" . $publicacion->id, 302); // 302: Found
        return redirect()->route("enlaces")->with('success', '¡El enlace fue editado correctamente!'); // 302: Found
    }

    public function eliminarLink(Request $request)
    {
        $link = Link::Find($request->link);
        if ($link === null) {
            // ? publicacion no encontrada en la BBDD
            return back(303)->withErrors([
                "publicacion" => "Ocurrió un error al intentar eliminar el enlace."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para eliminar este comentario."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $link->estatus = false;
        $link->save(); // cargamos usuarie a la BBDD

        return back(302)->with([
            "success" => "¡El enlace fue eliminado correctamente!"
        ]); // 302: Found
    }
}
