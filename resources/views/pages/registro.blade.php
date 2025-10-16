@extends('app')

@section('titulo', 'Registrarse')

@section('contenido')

    <div class="col-10 col-md-8 col-lg-4  mx-auto my-5">
        <div class="text-center">
            <h2>Registrarse</h2>
        </div>
        <form action="/registrar-usuario" method="POST" class="text-center py-5" enctype="multipart/form-data">

            <div class="login__group">
                <div>
                    <label for="nombre" class="login__label">Nombre</label>
                    <input type="text" placeholder="Eje: Juan" id="nombre" name="nombre" class="login__input"
                        required>
                </div>

                <div>
                    <label for="apellido" class="login__label">Apellido</label>
                    <input type="text" placeholder="Eje: Gonzales" id="apellido" name="apellido" class="login__input"
                        required>
                </div>

                <div>
                    <label for="email" class="login__label">Email</label>
                    <input type="email" placeholder="Eje: correoelectronico@email.com" id="email" name="email"
                        class="login__input" required>
                </div>

                <div>
                    <label for="password" class="login__label">Contraseña</label>
                    <input type="password" id="password" name="contraseña" class="login__input">
                </div>
            </div>

            @csrf
            <div class="pt-3">
                <button type="submit" class="login__button">Registrar</button>
            </div>
        </form>

        <i class="ri-close-line login__close" id="login-close"></i>
    </div>

@endsection
