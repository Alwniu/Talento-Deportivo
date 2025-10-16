<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use App\Models\DisciplinaPublicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ControladorDisciplina extends Controller
{
    // AGREGAR DISCIPLINAS
    public function crear(Request $request)
    {   
        $validador = Validator::make(
            $request->only(["nombre", "descripcion"]),
            [
                "nombre" => "required|between:3,100",
                "descripcion" => "required|between:3,100"
            ],
            [
                "nombre.required" => "El campo nombre de disciplina es obligatorio.",
                "nombre.between" => "El campo nombre de disciplina debe tener entre :min y :max caracteres.",

                "descripcion.required" => "El campo descripcion de disciplina es obligatorio.",
                "descripcion.between" => "El campo descripcion de disciplina debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuario no autenticade, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "Para poder añadir una disciplina es necesario iniciar sesión con un administrador."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $rr = Disciplina::where('nombre', $camposValidados["nombre"])->where('estatus', 0)->first();
        $rs = Disciplina::where('nombre', $camposValidados["nombre"])->where('estatus', 1)->first();

        if ($rr) {
            $restablecer = Disciplina::where('nombre', $camposValidados["nombre"])->where('estatus', 0)->first();
            $restablecer->nombre = $camposValidados["nombre"];
            $restablecer->descripcion = $camposValidados["descripcion"];
            $restablecer->estatus = true;

            $restablecer->save();

            // Disciplina::where('nombre', $camposValidados["nombre"])->where('estatus', 0)->update(['estatus' => 1])->update(['descripcion' => '$camposValidados["descripcion"]']);
        
            return redirect()->route("disciplina-dash")->with('success', '¡La disciplina fue agregada correctamente!');
            
        } elseif ($rs) {
            return redirect("/agregar-disciplina", 303)->withErrors([
                "error" => "La disciplina ya esta agregada."
            ])->withInput(); // 303: See Other
        } else {
            $disciplinas = new Disciplina();

            $disciplinas->nombre = $camposValidados["nombre"];
            $disciplinas->descripcion = $camposValidados["descripcion"];

            $disciplinas->save();
            return redirect()->route("disciplina-dash")->with('success', '¡La disciplina fue agregada correctamente!');
        }
    }

    public function vistaEditarDisciplina($id)
    {
        $disciplina = Disciplina::where("id", $id)
            ->where("estatus", 1)
            ->first();

        if ($disciplina === null) {
            // ? publicacion no encontrada en la BBDD
            return abort(404);
        }

        return view("dashboard.pages.editar-disciplina", [
            "disciplina" => $disciplina,
        ]);
    }

    public function editarDisciplina(Request $request, $id)
    {

        if (!Auth::check()) {
            return redirect()->back();
        }

        $validador = Validator::make(
            $request->only(["nombre", "descripcion"]),
            [
                "nombre" => "required|between:3,100",
                "descripcion" => "required|between:3,100"
            ],
            [
                "nombre.required" => "El campo nombre de disciplina es obligatorio.",
                "nombre.between" => "El campo nombre de disciplina debe tener entre :min y :max caracteres.",

                "descripcion.required" => "El campo descripcion de disciplina es obligatorio.",
                "descripcion.between" => "El campo descripcion de disciplina debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $disciplina = Disciplina::Find($id);
        if ($disciplina === null) {
            // ? disciplina no encontrada en la BBDD
            return back(303)->withErrors([
                "disciplina" => "Ocurrió un error al intentar editar la publicación."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $disciplina->nombre = $camposValidados["nombre"];
        $disciplina->descripcion = $camposValidados["descripcion"];

        $disciplina->save(); // cargamos usuarie a la BBDD

        // return redirect("/publicaciones/" . $publicacion->id, 302); // 302: Found
        return redirect()->route("dashboard")->with('success', '¡La disciplina fue editada correctamente!'); // 302: Found
    }

    public function deshabilitarDisciplina(Request $request)
    {
        $disciplinas = Disciplina::Find($request->disciplina);
        if ($disciplinas === null) {
            // ? publicacion no encontrada en la BBDD
            return redirect("/dashboard", 303)->withErrors([
                "disciplina" => "Ocurrió un error al intentar deshabilitar la disciplina."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para deshabilitar esta disciplina."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $disciplinas->estatus = false;

        if ($disciplinas->estatus === false) {
            $disciplinasPublicacion = DisciplinaPublicacion::query()->where('disciplina_id', $request->disciplina);
            $disciplinasPublicacion->delete();
        }
        
        $disciplinas->save(); // cargamos usuarie a la BBDD

        return redirect("/dashboard", 302)->with([
            "success" => "¡La disciplina fue deshabilitada correctamente!"
        ]); // 302: Found
    }

    public function habilitarDisciplina(Request $request)
    {
        $disciplinas = Disciplina::Find($request->disciplina);
        if ($disciplinas === null) {
            // ? publicacion no encontrada en la BBDD
            return redirect("/dashboard", 303)->withErrors([
                "disciplina" => "Ocurrió un error al intentar habilitar la disciplina."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para habilitar esta disciplina."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $disciplinas->estatus = true;

        if ($disciplinas->estatus === true) {
            $disciplinasPublicacion = DisciplinaPublicacion::query()->where('disciplina_id', $request->disciplina);
            $disciplinasPublicacion->delete();
        }
        
        $disciplinas->save(); // cargamos usuarie a la BBDD

        return redirect("/dashboard", 302)->with([
            "success" => "¡La disciplina fue habilitada correctamente!"
        ]); // 302: Found
    }
}
