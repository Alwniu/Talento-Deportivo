@extends('adm')

@section('titulo', 'Editar evento')

@section('contenido')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
        <li class="breadcrumb-item">
            <a class="link-body-emphasis" href="{{route('dashboard')}}">
                <span>Dashboard</span>
            </a>
        </li>
      <li class="breadcrumb-item active" aria-current="page">
        Eventos
      </li>
    </ol>
</nav>

<div class="row justify-content-around align-items-center mt-5">
    <div class="col-md-8 mb-5">
        <form action="/evento/{{$evento->id}}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <div class="login__group">
                <div>
                    <label for="motivo" class="login__label">Motivo</label>
                    <input type="text" id="motivo" name="motivo" class="login__input" value="{{$evento->motivo}}" required>
                </div>

                <div>
                    <label for="lugar" class="login__label">Lugar</label>
                    <input type="text" id="lugar" name="lugar" class="login__input" value="{{$evento->lugar}}" required>
                </div>

                <div>
                    <label for="fecha" class="login__label">Fecha</label>
                    <input type="date" id="fecha" name="fecha" min="@php echo date('Y-m-d');@endphp" class="login__input" value="{{$evento->fecha}}" required>
                </div>

                <div>
                    <label for="hora" class="login__label">Hora</label>
                    <input type="time" id="hora" name="hora" class="login__input" value="{{$evento->hora}}" required>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" name="editar" value="Editar" class="login__button">Editar</button>
            </div>
        </form>
    </div>
</div>

@endsection