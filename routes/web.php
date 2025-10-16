<?php

use App\Http\Controllers\ControladorComentario;
use App\Http\Controllers\ControladorContacto;
use App\Http\Controllers\ControladorDisciplina;
use App\Http\Controllers\ControladorEvento;
use App\Http\Controllers\ControladorLink;
use App\Http\Controllers\ControladorPagina;
use App\Http\Controllers\ControladorPaginaDashboard;
use App\Http\Controllers\ControladorPublicacion;
use App\Http\Controllers\ControladorUsuario;
use Illuminate\Support\Facades\Route;



Route::get('/', [ControladorPagina::class, "inicio"])->name("inicio")->middleware('visitas');


Route::get("/registarse", [ControladorPagina::class, "registrar"])->name("registrarse");
Route::get("/salir-user", [ControladorUsuario::class, "logout"])->name("salir");
Route::post('/registrar-usuario', [ControladorUsuario::class, "registrar"]);
Route::post("/entrar-user", [ControladorUsuario::class, "login"]);



Route::get('/editar-comentario/{id}', [ControladorComentario::class, "vistaEditarComentario"])->name("editar-comentario");
Route::put("/editar-comentario/{id}", [ControladorComentario::class, "editarComentario"]);

Route::get('/editar-enlace/{id}', [ControladorLink::class, "vistaEditarLink"])->name("editar-enlace");
Route::put("/editar-enlace/{id}", [ControladorLink::class, "editarLink"]);


Route::get('/contactanos', [ControladorPagina::class, "contactanos"])->name("contactanos");

Route::get('/mision-vision', [ControladorPagina::class, "misionVision"])->name("mision-vision");
Route::get('/resena-historica', [ControladorPagina::class, "resenaHistorica"])->name("resena-historica");
Route::get('/simbolos-institucionales', [ControladorPagina::class, "simbolosInst"])->name("simbolos-institucionales");
Route::get('/enlaces', [ControladorPagina::class, "link"])->name("enlaces");

Route::get('/publicaciones', [ControladorPublicacion::class, "listarPublicaciones"])->name("publicaciones");
Route::get("/publicaciones/{id}", [ControladorPublicacion::class, "informacionPublicacion"])->name("publicacion");
Route::put("/publicaciones/{id}", [ControladorPublicacion::class, "editarPublicacion"]);
Route::put("/evento/{id}", [ControladorEvento::class, "editarEvento"]);
Route::put("/disciplina/{id}", [ControladorDisciplina::class, "editarDisciplina"]);

Route::group(['middleware' => 'userlog'], function() {

    Route::get('/editar-perfil', [ControladorPagina::class, "editarPerfil"])->name("editar-perfil");
    Route::put("/perfil", [ControladorUsuario::class, "editarPerfil"]);
    Route::get('/update-rol', [ControladorUsuario::class, "updateRole"]);
});

Route::group(['middleware' => 'useradmin'], function() {

    Route::get('/dashboard', [ControladorPaginaDashboard::class, "inicioDashboard"])->name("dashboard");
    Route::get('/agregar-publicacion', [ControladorPaginaDashboard::class, "publicacionDashboard"])->name("publicacion-dash");
    Route::get('/agregar-evento', [ControladorPaginaDashboard::class, "eventoDashboard"])->name("evento-dash");
    Route::get('/agregar-disciplina', [ControladorPaginaDashboard::class, "disciplinaDashboard"])->name("disciplina-dash");
    Route::get('/agregar-link', [ControladorPaginaDashboard::class, "linkDashboard"])->name("enlace-dash");
    Route::get('/ver-usuario', [ControladorPaginaDashboard::class, "usuarioDashboard"])->name("usuario-dash");
    Route::get("/publicaciones/{id}/editar", [ControladorPublicacion::class, "vistaEditarPublicacion"])->name("editarPublicacion");
    Route::get("/evento/{id}/editar", [ControladorEvento::class, "vistaEditarEvento"])->name("editarEvento");
    Route::get("/disciplina/{id}/editar", [ControladorDisciplina::class, "vistaEditarDisciplina"])->name("editarDisciplina");

});

Route::post('/agregar-publicacion', [ControladorPublicacion::class, "crear"]);
Route::post('/agregar-evento', [ControladorEvento::class, "crear"]);
Route::post('/agregar-disciplina', [ControladorDisciplina::class, "crear"]);
Route::post('/agregar-link', [ControladorLink::class, "crear"]);
Route::post("/comentario", [ControladorComentario::class, "publicarComentario"]);

Route::put("/eliminar-publicacion", [ControladorPublicacion::class, "eliminarPublicacion"])->name("eliminar-publicacion");
Route::put("/eliminar-comentario", [ControladorComentario::class, "eliminarComentario"])->name("eliminar-comentario");
Route::put("/eliminar-enlace", [ControladorLink::class, "eliminarLink"])->name("eliminar-enlace");
Route::put("/eliminar-evento", [ControladorEvento::class, "eliminarEvento"])->name("eliminar-evento");
Route::put("/habilitar-disciplina", [ControladorDisciplina::class, "habilitarDisciplina"])->name("habilitar-disciplina");
Route::put("/deshabilitar-disciplina", [ControladorDisciplina::class, "deshabilitarDisciplina"])->name("deshabilitar-disciplina");
Route::put("/eliminar-usuario", [ControladorUsuario::class, "eliminarUsuario"])->name("eliminar-usuario");

