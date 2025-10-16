@extends('app')

@section('titulo', 'Editar Perfil')

@section('contenido')

<div class="col-10 col-md-8 col-lg-4  mx-auto my-5">
    <div class="text-center">
        <h2>Editar Comentario</h2>
    </div>
    <form action="/editar-comentario/{{$comentarios->id}}" method="POST" class="text-center py-5" enctype="multipart/form-data">

        <textarea class="login__input" name="cuerpo" id="cuerpo" placeholder="Escribe tu comentario aqui" cols="10" rows="5">{{$comentarios->cuerpo}}</textarea>

        
        @method('PUT')
	    @csrf
        <div class="pt-3">
            <button type="submit" class="login__button">Editar</button>
        </div>
    </form>

    <i class="ri-close-line login__close" id="login-close"></i>
</div>

@endsection
