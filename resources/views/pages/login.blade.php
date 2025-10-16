@extends('app')

@section('titulo', 'Acceso Privado')

@section('contenido')

<div class="col-10 col-md-8 col-lg-4  mx-auto my-5">
    <form action="/entrar-privado" method="POST" class="text-center py-5" enctype="multipart/form-data" autocomplete="off">

        <div class="login__group">
            <div>
                <label for="user" class="login__label">Usuario</label>
                <input type="email" placeholder="Escribe tu usuario" id="user" name="user" class="login__input">
            </div>

            <div>
                <label for="password" class="login__label">Contraseña</label>
                <input type="password" placeholder="Ingresa tu contraseña" id="password" name="password" class="login__input">
            </div>
        </div>

        @csrf
        <div class="pt-3">
            <button type="submit" class="login__button">Entrar</button>
        </div>
    </form>

    <i class="ri-close-line login__close" id="login-close"></i>
</div>

@endsection
