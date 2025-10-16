@extends('app')

@section('titulo', 'Enlaces')

@section('contenido')

    <section class="content-header" style="--bg-img:url('{{ asset('img/bg.png') }}')">
        <h2>@yield('titulo')</h2>
    </section>
    <div class="row m-1">
        <div class="col-12">
            <article id="" class=" container">
                <div class="row justify-content-center py-5">
                    @if (count($links) > 0)
                        @foreach ($links as $link)
                            <div class="col-12 col-md-10 mb-3">
                                <h3>
                                    <div class="dropdown">
                                        {{ $link->nombre }}
                                        @if (Auth::check())
                                            @if (Auth::user()->rol == true)
                                                <i class="ri-more-fill h4 ps-3" data-bs-toggle="dropdown"
                                                    aria-expanded="false"></i>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item nav__link"
                                                            href="{{ route('editar-enlace', $link->id) }}">Editar</a>
                                                    </li>
                                                    <form action="/eliminar-enlace" method="post">
                                                        @method('PUT')
                                                        @csrf

                                                        <input type="hidden" name="link" value="{{ $link->id }}">
                                                        <li><button type="submit"
                                                                class="dropdown-item nav__link">Eliminar</button></li>

                                                    </form>
                                                </ul>
                                            @endif
                                        @endif
                                    </div>
                                </h3>
                                <a class="bg-body-secondary rounded p-2" href="{{ $link->url }}"
                                    target="_blank">{{ $link->url }}</a>
                            </div>
                        @endforeach
                    @else
                        <h5>No se encontro nada</h5>
                    @endif
                </div>
            </article>
        </div>
    </div>

@endsection
