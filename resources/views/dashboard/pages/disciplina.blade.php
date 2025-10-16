@extends('adm')

@section('titulo', 'Agregar Disciplina')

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
        <form action="/agregar-disciplina" method="post" enctype="multipart/form-data">
            <div class="login__group">
                <div>
                    <label for="nombre" class="login__label">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="login__input" required>
                </div>

                <div>
                    <label for="descripcion" class="login__label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="login__input" rows="5" required></textarea>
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