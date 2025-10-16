<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ControladorUsuario extends Controller
{
    //Registrar Usuario
    public function registrar(Request $request, Usuario $usuarios)
    {
        if (Auth::check()) {
            return redirect()->route('inicio');
        }

        $validador = Validator::make(
            $request->only(["nombre", "apellido", "email", "contraseña"]),
            [
                "nombre" => "required|between:3,100",
                "apellido" => "required|between:3,100",
                "email" => "required|between:3,100",
                "contraseña" => "required|between:3,40"
            ],
            [
                "nombre.required" => "El campo nombre de usuario es obligatorio.",
                "nombre.between" => "El campo nombre de usuario debe tener entre :min y :max caracteres.",

                "apellido.required" => "El campo apellido de usuario es obligatorio.",
                "apellido.between" => "El campo apellido de usuario debe tener entre :min y :max caracteres.",

                "email.required" => "El campo email de usuario es obligatorio.",
                "email.between" => "El campo email de usuario debe tener entre :min y :max caracteres.",

                "contraseña.between" => "El campo contraseña debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $usuario = new Usuario();

        $usuario->nombre = $camposValidados["nombre"];
        $usuario->apellido = $camposValidados["apellido"];
        $usuario->email = $camposValidados["email"];
        $usuario->contraseña = Hash::make($camposValidados["contraseña"]);

        $usuario->save();

        $request->session()->regenerate(); // evitamos session fixation
        Auth::login($usuario); // iniciamos sesion como nueve usuarie
        return redirect("/", 302)->with('success', '¡EL usuario fue registrado correctamente!'); // 302: Found
    }

    // Editar ROL
    public function updateRole(Request $request)
    {
        if (!Auth::check()) {
            return redirect(route('inicio'));
        }

        if (Auth::user()->id == $request->id) {
            return response()->json();
        }
        
        $usuario = Usuario::findOrFail($request->id)->update(['rol' => $request->rol]);

        return response()->json();
    }

    public function editarPerfil(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('inicio');
        }
        
        $validador = Validator::make(
            $request->only(["nombre", "apellido", "email", "contraseña"]),
            [
                "nombre" => "required|between:3,100",
                "apellido" => "required|between:3,100",
                "email" => "required|between:3,100",
                "contraseña" => "required|between:3,40"
            ],
            [
                "nombre.required" => "El campo nombre de usuario es obligatorio.",
                "nombre.between" => "El campo nombre de usuario debe tener entre :min y :max caracteres.",

                "apellido.required" => "El campo apellido de usuario es obligatorio.",
                "apellido.between" => "El campo apellido de usuario debe tener entre :min y :max caracteres.",

                "email.required" => "El campo email de usuario es obligatorio.",
                "email.between" => "El campo email de usuario debe tener entre :min y :max caracteres.",

                "contraseña.between" => "El campo contraseña debe tener entre :min y :max caracteres.",
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuario no autenticade, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "Para poder editar tu cuenta primero es necesario iniciar sesión."
            ])->withInput(); // 303: See Other
        }

        //* campos validos y autenticade
        $camposValidados = $validador->validated();

        $usuario = Usuario::find(Auth::id());

        $usuario->nombre = $camposValidados["nombre"];
        $usuario->apellido = $camposValidados["apellido"];
        $usuario->email = $camposValidados["email"];
        if ($camposValidados["contraseña"]) {
            $usuario->contraseña = Hash::make($camposValidados["contraseña"]);
        }

        $usuario->save(); // cargamos usuarie a la BBDD

        // return redirect("/perfil", 302); // 302: Found
        return redirect("/", 302)->with('success', '¡El usuario fue editado correctamente!');
    }

    public function eliminarUsuario(Request $request)
    {
        $usuarios = Usuario::Find($request->usuario);
        if ($usuarios === null) {
            // ? publicacion no encontrada en la BBDD
            return redirect("/ver-usuario", 303)->withErrors([
                "usuario" => "Ocurrió un error al intentar eliminar el usuario."
            ])->withInput(); // 303: See Other
        }

        if (Auth::guest()) {
            //? usuarie no autenticade como administrador, no puede editar
            return redirect("/", 303)->withErrors([
                "autenticacion" => "No tiene permisos necesarios para eliminar este usuario."
            ])->withInput(); // 303: See Other
        }

        if (Auth::user()->id == $request->usuario) {
            return redirect("/ver-usuario", 303)->withErrors([
                "usuario" => "Tu sesion esta abierta."
            ])->withInput(); // 303: See Other
        }

        //* publicacion valida y autenticade
        
        $usuarios->estatus = false;
        
        $usuarios->save(); // cargamos usuarie a la BBDD

        return redirect("/ver-usuario", 302)->with([
            "success" => "¡El usaurio fue eliminado correctamente!"
        ]); // 302: Found
    }

    public function login(Request $request)
    {
        $validador = Validator::make(
            $request->only(["email", "contraseña"]),
            [
                "email" => "required|max:100",
                "contraseña" => "required|between:3,40"
            ],
            [
                "email.required" => "El campo correo de usuario es obligatorio.",
                "email.max" => "El correo de usuario no puede ser mayor de :max caracteres.",
                "contraseña.required" => "El campo contraseña es obligatorio.",
                "contraseña.between" => "El campo contraseña debe tener entre :min y :max caracteres."
            ]
        );

        if ($validador->fails()) {
            // ? campos invalidos
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }

        $camposValidados = $validador->validated();

        $userRol = Usuario::where('email', $camposValidados['email'])->where('rol', 1)->first();
           
        if ($userRol) {
            $credetials = [
                'email' => $camposValidados['email'],
                'password' => $camposValidados['contraseña'],
                'rol' => $userRol['rol']
            ];
        } else {
            $credetials = [
                'email' => $camposValidados['email'],
                'password' => $camposValidados['contraseña']
            ];
        } 

        if (Auth::attempt($credetials)) {
            // * inicio de sesion exitoso
            $request->session()->regenerate(); // evitamos session fixation
            return redirect()->back(302)->with('success', 'Inicio de sesión correctamente!'); // 302: Found
        } else {
            // ? inicio de sesion fallido
            $validador->errors()->add(
                "autenticacion",
                "Las credenciales ingresadas no son correctas. Por favor verificá que escribiste correctamente los datos."
            );
            return back(303)->withErrors($validador)->withInput(); // 303: See Other
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->back();
        
    }
}
