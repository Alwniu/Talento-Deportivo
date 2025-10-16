@extends('adm')

@section('titulo', 'Dashboard')

@section('contenido')

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
            <li class="breadcrumb-item active" aria-current="page">
                Dashboard
            </li>
            <li class="ms-auto">
                <span class="px-3 py-2 bg-body-secondary rounded text-black">
                    <i class="ri-eye-line"></i>
                    {{ $totalVisitas }}
                </span>
            </li>
        </ol>
    </nav>

    <div class="row clearfix">
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="widget">
                <div class="widget-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="state">
                            <h6>Usuarios registrados</h6>
                            <h2>{{ $count_U }}</h2>
                        </div>
                        <div class="icon">
                            <i class="ri-user-line"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="widget">
                <div class="widget-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="state">
                            <h6>Publicaciones</h6>
                            <h2>{{ count($publicaciones) }}</h2>
                        </div>
                        <div class="icon">
                            <i class="ri-global-fill"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="widget">
                <div class="widget-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="state">
                            <h6>Eventos</h6>
                            <h2>{{ count($eventos) }}</h2>
                        </div>
                        <div class="icon">
                            <i class="ri-slideshow-fill"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="widget">
                <div class="widget-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="state">
                            <h6>Disciplina</h6>
                            <h2>{{ count($disciplinas) }}</h2>
                        </div>
                        <div class="icon">
                            <i class="ri-football-line"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-around align-items-start">
        @if (count($eventos) > 0)
            <div class="col-12 col-md-8 col-lg-6 shadow card-dashboard-event mb-5 bg-white">
                <div class="card-body p-4 position-relative">
                    <div class="mb-4">
                        <h5 class="card-title">Eventos</h5>
                    </div>
                    <div class="timeline-widget">

                        <table id="eventoTable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Motivo</th>
                                    <th>Lugar</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventos as $evento)
                                    <tr>
                                        <td>{{ $evento->motivo }}</td>
                                        <td>{{ $evento->lugar }}</td>
                                        <td>{{ $evento->fecha }}</td>
                                        <td>{{ $evento->hora }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="/evento/{{ $evento->id }}/editar" class="btn btn-success me-1"><i
                                                        class="ri-edit-line"></i></a>
                                                <form action="/eliminar-evento" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <input type="hidden" name="evento" value="{{ $evento->id }}">
                                                    <button type="submit" class="boton-eliminar btn btn-danger"><i
                                                            class="ri-delete-bin-line"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
        @if (count($disciplinas) > 0)
            <div class="col-md-8 col-lg-5 shadow card-dashboard-event bg-white">
                <div class="timeline-widget card-body p-4 position-relative">
                    <div class="mb-4">
                        <h5 class="card-title">Disciplinas</h5>
                    </div>

                    <table id="disciplinaTable" class="table table-striped mt-5">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($disciplinas as $disciplina)
                                <tr>
                                    <td class="text-capitalize">{{ $disciplina->nombre }}</th>
                                    <td>
                                        <div class="d-flex">
                                            <a href="/disciplina/{{ $disciplina->id }}/editar"
                                                class="btn btn-success me-1"><i class="ri-edit-line"></i></a>
                                            @if ($disciplina->estatus == 1)
                                                <form action="/deshabilitar-disciplina" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <input type="hidden" name="disciplina" value="{{ $disciplina->id }}">
                                                    <button type="submit"
                                                        class="boton-eliminar btn btn-warning">Activo</button>
                                            @endif
                                            @if ($disciplina->estatus == 0)
                                                <form action="/habilitar-disciplina" method="post">
                                                    @method('PUT')
                                                    @csrf
                                                    <input type="hidden" name="disciplina" value="{{ $disciplina->id }}">

                                                    <button type="submit"
                                                        class="boton-eliminar btn btn-danger">Inactivo</button>
                                            @endif
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        @endif


        @if (count($publicaciones) > 0)
            <div class="col-10 rounded-4 py-3 mt-5 shadow bg-white">
                <div class="timeline-widget">
                    <table id="publicacionTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titulo</th>
                                <th>Imagen</th>
                                <th>Fecha</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($publicaciones as $publicacion)
                                <tr>
                                    <td>{{ $publicacion->titulo }}</td>
                                    <td>
                                        <img width="80"
                                            src="{{ $publicacion->imagen != null ? '/storage/publicaciones/' . $publicacion->imagen : '/assets/sinportada.png' }}"
                                            alt="{{ $publicacion->titulo }}">
                                    </td>
                                    <td>{{ $publicacion->created_at->diffForHumans() }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="/publicaciones/{{ $publicacion->id }}/editar"
                                                class="btn btn-success me-1"><i class="ri-edit-line"></i></a>
                                            <form action="/eliminar-publicacion" method="post">
                                                @method('PUT')
                                                @csrf
                                                <input type="hidden" name="publicacion" value="{{ $publicacion->id }}">
                                                <button type="submit" class="boton-eliminar btn btn-danger"><i
                                                        class="ri-delete-bin-line"></i></button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>

        @endif
    </div>

@endsection
