<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">

    <!--=============== REMIXICONS ===============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <!--=============== BOOTSTRAP ===============-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!--=============== CSS ===============-->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    <!--=============== DATATABLES ===============-->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.4/css/dataTables.bootstrap5.css">

    <title>@yield('titulo')</title>
</head>

<body>


    <!--=============== BARRA LATERAL ===============-->
    <div class="wrapper">
        <aside id="sidebar" class="js-sidebar">
            <!-- Content For Sidebar -->
            <div>
                <div class="sidebar-logo">
                    <a href="{{ route('dashboard') }}"><img src="{{ asset('img/logo.png') }}" alt=""></a>
                </div>
                <ul class="sidebar-nav">
                    <li class="sidebar-item">
                        <a href="{{ route('dashboard') }}"
                            class="sidebar-link @if (request()->is('dashboard')) active @endif">
                            <i class="ri-dashboard-line pe-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('publicacion-dash') }}"
                            class="sidebar-link @if (request()->is('agregar-publicacion')) active @endif"><i
                                class="ri-global-fill pe-2"></i>
                            Publicación
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('evento-dash') }}"
                            class="sidebar-link @if (request()->is('agregar-evento')) active @endif"><i
                                class="ri-slideshow-fill pe-2"></i>
                            Evento
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('disciplina-dash') }}"
                            class="sidebar-link @if (request()->is('agregar-disciplina')) active @endif"><i
                                class="ri-football-line pe-2"></i>
                            Disciplina
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('enlace-dash') }}"
                            class="sidebar-link @if (request()->is('agregar-link')) active @endif"><i
                                class="ri-links-line"></i>
                            Enlaces
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('usuario-dash') }}"
                            class="sidebar-link @if (request()->is('ver-usuario')) active @endif"><i
                                class="ri-user-3-line"></i>
                            Usuarios
                        </a>
                    </li>
                </ul>
            </div>
        </aside>
        <div class="main">
            <nav class="navbar navbar-expand px-3 border-bottom">
                <button class="btn" id="sidebar-toggle" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-collapse navbar">
                    <ul class="navbar-nav">
                        <li class="nav__item dropdown">
                            <a href="#" data-bs-toggle="dropdown" class="nav__link pe-md-0"><i
                                    class="ri-user-2-line pe-2"></i></a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="{{ route('inicio') }}" class="dropdown-item nav__link">Regresar

                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
            <!--=============== DASHBOARD ===============-->
            <div class="content-dashboard px-3 py-5">
                <div class="container-fluid">

                    @include('partials.errores')
                    @include('partials.exitos')

                    @yield('contenido')

                </div>
            </div>
        </div>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!--=============== MAIN JS ===============-->
    <script src="{{ asset('js/adm.js') }}"></script>

    <!--=============== BOOTSTRAP ===============-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>

    <!--=============== DATATABLES ===============-->
    <script src="https://cdn.datatables.net/2.1.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.4/js/dataTables.bootstrap5.js"></script>

    <script>
        $(document).ready(function() {
            $('#publicacionTable').DataTable({
                info: false,
                columnDefs: [{
                        className: "text-center",
                        targets: [2, 3]
                    },
                    {
                        orderable: false,
                        targets: [3]
                    }
                ],
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "",
                    "search": "Buscar",
                    "aria": {
                        "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                }
            });

            $('#disciplinaTable').DataTable({
                info: false,
                lengthMenu: [5],
                lengthChange: false,
                columnDefs: [{
                    orderable: false,
                    targets: [1]
                }],
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "",
                    "search": "Buscar",
                    "aria": {
                        "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                }

            });

            $('#eventoTable').DataTable({
                info: false,
                lengthMenu: [5],
                lengthChange: false,
                columnDefs: [{
                    orderable: false,
                    targets: [4]
                }],
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "",
                    "search": "Buscar",
                    "aria": {
                        "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                }

            });

            $('#usuarioTable').DataTable({
                info: false,
                columnDefs: [{
                    orderable: false,
                    targets: [3, 4]
                }],
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "",
                    "search": "Buscar",
                    "aria": {
                        "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                }

            });
        });
    </script>

</body>

</html>
