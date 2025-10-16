@extends('adm')

@section('titulo', 'Editar Disciplina')

@section('contenido')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
        <li class="breadcrumb-item">
            <a class="link-body-emphasis" href="{{route('dashboard')}}">
                <span >Dashboard</span>
            </a>
        </li>
      <li class="breadcrumb-item active" aria-current="page">
        Disciplina
      </li>
    </ol>
</nav>

<div class="row justify-content-around align-items-center mt-5">
    <div class="col-md-8 mb-5">
        <form action="/disciplina/{{$disciplina->id}}" method="post" enctype="multipart/form-data">
            @method('PUT')
            <div class="login__group">
                <div>
                    <label for="nombre" class="login__label">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="login__input" value="{{$disciplina->nombre}}" required>
                </div>

                <div>
                    <label for="descripcion" class="login__label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="login__input" rows="5" required>{{$disciplina->descripcion}}</textarea>
                </div>
            </div>
            
            @csrf
            <div class="pt-4">
                <button type="submit" name="editar" value="Editar" class="login__button">Editar</button>
            </div>
        </form>
    </div>
</div>

@endsection