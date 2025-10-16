@extends('adm')

@section('titulo', 'Editar Enlaces')

@section('contenido')

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
            <li class="breadcrumb-item">
                <a class="link-body-emphasis" href="{{ route('dashboard') }}">
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Enlaces
            </li>
        </ol>
    </nav>

    <div class="row justify-content-around align-items-center mt-5">
        <div class="col-md-8 mb-5">
            <form action="/editar-enlace/{{ $link->id }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf

                <div class="login__group">
                    <div>
                        <label for="nombre" class="login__label">Nombre De la Institución</label>
                        <input type="text" id="nombre" name="nombre" class="login__input" value="{{ $link->nombre }}"
                            required>
                    </div>

                    <div>
                        <label for="url" class="login__label">URL</label>
                        <input type="text" id="url" name="url" class="login__input" value="{{ $link->url }}"
                            required>
                    </div>

                </div>

                <div class="pt-4">
                    <button type="submit" name="editar" value="Editar" class="login__button">Editar</button>
                </div>
            </form>
        </div>
    </div>

@endsection
