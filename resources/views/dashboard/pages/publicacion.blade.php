@extends('adm')

@section('titulo', 'Agregar Publicación')

@section('contenido')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
        <li class="breadcrumb-item">
            <a class="link-body-emphasis" href="{{route('dashboard')}}">
                <span>Dashboard</span>
            </a>
        </li>
      <li class="breadcrumb-item active" aria-current="page">
        Publicación
      </li>
    </ol>
</nav>

<div class="row justify-content-around align-items-center mt-5">
    <div class="col-md-8 mb-5">
        <form action="/agregar-publicacion" method="POST" enctype="multipart/form-data">
            
            <div class="login__group">
                <div>
                    <label for="titulo" class="login__label">Titulo</label>
                    <input type="text" id="titulo" name="titulo" class="login__input" required>
                </div>

                <div>
                    <label for="descripcion" class="login__label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="login__input" rows="5"></textarea required>
                </div>

                <div>
                    <label for="imagen" class="login__label">Imagen</label>
                    <input type="file" id="imagen" name="imagen" accept="image/png,image/jpeg,image/jpg" class="login__input" required>
                </div>
                <div>
                    <label for="disciplina" class="login__label">Disciplina</label>
                    @if (count($disciplinas) > 0)
                    @foreach ($disciplinas as $disciplina)
                    <input type="checkbox" class="btn-check" name="disciplinas[]" value="{{$disciplina->id}}" id="btn-check-{{$disciplina->id}}" autocomplete="off">
                    <label class="btn btn-outline-danger" for="btn-check-{{$disciplina->id}}">#{{ $disciplina->nombre }}</label>
                    @endforeach
                    @else
                    <p>No hay disciplinas agregadas</p>
                    @endif
                </div>
            </div>
            
            @csrf
            <div class="pt-4">
                <button type="submit" name="agregar" value="Agregar" class="login__button">Agregar</button>
            </div>
        </form>
    </div>
</div>

@endsection