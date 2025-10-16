<?php

namespace App\Http\Controllers;


use App\Models\Disciplina;
use App\Models\Evento;
use App\Models\Publicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ControladorPublicacion extends Controller
{
    // AGREGAR PUBLICACION
    public function crear(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route("inicio");
        }

        $validador = Validator::make(
            $request->only(["titulo", "disciplinas", "descripcion", "imagen"]),
            [
                "titulo" => "required|between:3,110",
                "descripcion" => "required|between:3,2000",
                "imagen" => "required|image|mimes:jpg,png,jpeg"
            ],
            [
                "titulo.required" => "El campo titulo es obligatorio.",
                "titulo.between" => "El campo titulo debe tener entre :min y :max caracteres.",

                "descripcion.required" => "El campo descripcion es obligatorio.",
                "descripcion.between" => "El campo descripcion debe tener entre :min y :max caracteres.",

                "imagen.required" => "El campo imagen es obligatorio.",
                "imagen.image" => "El archivo subido debe ser una imagen.",
                "imagen.mimes" => "El archivo subido es de una extensión no soportada.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade,
            return back(303)->withErrors([
                "autenticacion" => "Para escribir una publicación es necesario iniciar sesión."
            ])->withInput(); // 303: See Other
        }

        $camposValidados = $validador->validated();

        $publicaciones = new Publicacion();

        $publicaciones->titulo = $camposValidados['titulo'];
        $publicaciones->cuerpo = $camposValidados['descripcion'];

        if ($request->hasFile("imagen")) {
            // # imagen cargada
            $request->file("imagen")->store("/public/publicaciones"); // /storage/app/public/publicaciones/img.xyz
            $publicaciones->imagen = $request->file("imagen")->hashName();
        }

        $publicaciones->save();
        if (!empty($request->disciplinas)) {
            $publicaciones->disciplina()->attach($request->disciplinas);
        }

        return redirect()->route("publicacion-dash")->with('success', '¡La publicacion fue agregada correctamente!'); // 302: Found
    }

    // Mostrar Publicaciones
    public function listarPublicaciones(Request $request)
    {
        $publicaciones = Publicacion::query()->where('estatus', 1)->orderBy('id', 'desc')->paginate(10);
        if ($request->query("titulo")) {
            $publicaciones = $publicaciones->where("titulo", $request->query("titulo") . "%");
        }

        $eventos = Evento::query()->where('estatus', 1)->orderBy('id', 'desc')->paginate(6);

        return view("pages.publicaciones", [
            "publicaciones" => $publicaciones,
            "eventos" => $eventos,
            "query" => $request->query("titulo", "")
        ]);
    }

    //MOSTRAR INFORMACION DE LA PUBLICACION
    public function informacionPublicacion(Request $request, $id)
    {
        $publicacion = Publicacion::with("comentario")->where('estatus', 1)->findOrFail($id);

        $coment = $publicacion->comentario()->where('estatus', 1)->count();
        
        if ($publicacion === null) {
            // ? publicacion no encontrada en la BBDD
            return abort(404);
        }

        //* finalmente devuelve view con info de publicacion, errores y reacciones tomadas
        return view("pages.publicacion", compact('publicacion','coment'));
    }

    public function vistaEditarPublicacion($id)
    {
        $publicacion = Publicacion::with("disciplina")
            ->where("id", $id)
            ->where("estatus", 1)
            ->first();

        if ($publicacion === null) {
            // ? publicacion no encontrada en la BBDD
            return abort(404);
        }

        $disciplinas = Disciplina::All()->where('estatus', 1);

        return view("dashboard.pages.editar-publicacion", [
            "publicacion" => $publicacion,
            "disciplinas" => $disciplinas
        ]);
    }

    public function editarPublicacion(Request $request, $id)
    {

        if (!Auth::check()) {
            return redirect()->back();
        }

        $validador = Validator::make(
            $request->only(["titulo", "descripcion", "imagen"]),
            [
                "titulo" => "required|between:3,110",
                "descripcion" => "required|between:3,2000",
                "imagen" => "bail|image|mimes:jpg,png,jpeg"
            ],
            [
                "titulo.required" => "El campo titulo es obligatorio.",
                "titulo.between" => "El campo titulo debe tener entre :min y :max caracteres.",

                "descripcion.required" => "El campo descripcion es obligatorio.",
                "descripcion.between" => "El campo descripcion debe tener entre :min y :max caracteres.",

                "imagen.image" => "El archivo subido debe ser una imagen.",
                "imagen.mimes" => "El archivo subido es de una extensión no soportada.",
                "imagen.max" => "El archivo subido es demasiado pesado."
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $publicacion = Publicacion::Find($id);
        if ($publicacion === null) {
            // ? publicacion no encontrada en la BBDD
            return back(303)->withErrors([
                "publicacion" => "Ocurrió un error al intentar editar la publicación."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $publicacion->titulo = $camposValidados["titulo"];
        $publicacion->cuerpo = $camposValidados["descripcion"];

        if ($request->hasFile("imagen")) {
            // # imagen cargada
            $request->file("imagen")->store("/public/publicaciones"); // /storage/app/public/publicaciones/img.xyz
            $publicacion->imagen = $request->file("imagen")->hashName();
        }

        $publicacion->save(); // cargamos usuarie a la BBDD
        $publicacion->disciplina()->detach();
        if (!empty($request->disciplinas)) {
            $publicacion->disciplina()->attach($request->disciplinas);
        }

        return redirect()->route("dashboard")->with('success', '¡La publicacion fue editada correctamente!'); // 302: Found
    }

    public function eliminarPublicacion(Request $request)
    {
        $publicacion = Publicacion::Find($request->publicacion);
        if ($publicacion === null) {
            // ? publicacion no encontrada en la BBDD
            return redirect("/dashboard", 303)->withErrors([
                "publicacion" => "Ocurrió un error al intentar eliminar la publicación."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para eliminar esta publicación."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $publicacion->estatus = false;
        $publicacion->save(); // cargamos usuarie a la BBDD

        return redirect("/dashboard", 302)->with([
            "success" => "¡La publicación fue eliminada correctamente!"
        ]); // 302: Found
    }
}
