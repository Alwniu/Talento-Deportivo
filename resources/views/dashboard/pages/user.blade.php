@extends('adm')

@section('titulo', 'Ver Usuarios')

@section('contenido')

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb p-3 bg-body-tertiary rounded-3">
            <li class="breadcrumb-item">
                <a class="link-body-emphasis" href="{{route('dashboard')}}">
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Usuarios
            </li>
        </ol>
    </nav>
    <div class="col rounded-4 p-3 shadow bg-white">
        <div class="timeline-widget">
            <table id="usuarioTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Rol_A</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @if (Auth::check())
                    @foreach ($getRecord as $id => $usuario)
                    <tr>
                        <td class="text-capitalize">{{ $usuario->nombre }}</td>
                        <td class="text-capitalize">{{ $usuario->apellido }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            <div class="form-check form-switch">
                                <input data-id="{{ $usuario->id }}" class="form-check-input" type="checkbox"
                                    data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active"
                                    data-off="InActive" {{ $usuario->rol ? 'checked' : '' }}
                                    {{ Auth::user()->nombre == $usuario->nombre ? 'disabled' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center"> 
                                <form action="/eliminar-usuario" method="post">
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" name="usuario" value="{{ $usuario->id }}">
                                    <button type="submit" class="boton-eliminar btn btn-danger" {{ Auth::user()->nombre == $usuario->nombre ? 'disabled' : '' }}><i class="ri-delete-bin-line"></i></button>
                                </form>
                            </div>         
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        
    </div>
    

    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.form-check-input').change(function() {
                var rol = $(this).prop('checked') == true ? 1 : 0;
                var id = $(this).data('id');
                console.log(rol);

                $.ajax({
                    type: 'GET',
                    dataType: "json",
                    url: '/update-rol',
                    data: {
                        'rol': rol,
                        'id': id
                    },
                    success: function(data) {
                        $('#resp' + id).html(data.var);
                        console.log(data.var)
                    }
                })
            });
        });
    </script>

@endsection
