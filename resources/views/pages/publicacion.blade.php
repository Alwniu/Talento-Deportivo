@extends('app')

@section('titulo', "{$publicacion->titulo}")

@section('contenido')

    <div id="sesionNoticia" class="sesion-noticia container my-5">
        <section class="row justify-content-center">
            <div class="col-12 col-md-8 position-static border rounded shadow p-5">
                <h3 class="mb-0">{{ $publicacion->titulo }}</h3>
                @foreach ($publicacion->disciplina()->get() as $disciplina)
                    <strong class="d-inline-block mb-2 text-primary-emphasis">#{{ $disciplina->nombre }}</strong>
                @endforeach
                <div class="mb-1 text-body-secondary text-capitalize">{{ $publicacion->created_at->diffForHumans() }}</div>

                <figure class="image">
                    <img src="{{ $publicacion->imagen != null ? Storage::url('publicaciones/' . $publicacion->imagen) : '/assets/sinportada.png' }}"
                        alt="">
                </figure>
                <?php $parrafos = explode("\n", $publicacion->cuerpo); ?>
                @foreach ($parrafos as $parrafo)
                    @if (trim($parrafo) != '')
                        <p class="">{{ $parrafo }}</p>
                    @endif
                @endforeach
            </div>
            <div class="col-12 col-md-8 mt-5 p-md-5" id="comentario">
                <form action="/comentario" method="post" enctype="multipart/form-data">

                    <h4>Comentario ({{ $coment }})</h4>
                    <input type="hidden" name="id" value="{{ $publicacion->id }}" />
                    <textarea class="login__input" name="cuerpo" id="cuerpo" placeholder="Escribe tu comentario aqui" cols="10"
                        rows="5"></textarea>
                    @csrf
                    <button type="submit" class="login__button">Comentar</button>
                </form>
                @if (count($publicacion->comentario) > 0)
                    @foreach ($publicacion->comentario as $comentario)
                        @if ($comentario->estatus == 1)
                            <div class="mt-4 pb-2 px-4 bg-white rounded border position-relative">

                                @if (Auth::check())
                                    @if (Auth::user()->rol == 1)
                                        <div class="dropdown position-absolute top-0 end-0 px-2">
                                            <i class="ri-more-fill" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                            <ul class="dropdown-menu">
                                                <form action="/eliminar-comentario" method="post">
                                                    @method('PUT')
                                                    @csrf

                                                    <input type="hidden" name="comentario" value="{{ $comentario->id }}">
                                                    <li><button type="submit"
                                                            class="dropdown-item nav__link">Eliminar</button></li>

                                                </form>
                                            </ul>
                                        </div>
                                    @endif
                                    @if (Auth::user()->nombre == $comentario->usuario->nombre && Auth::user()->apellido == $comentario->usuario->apellido)
                                        <div class="dropdown position-absolute top-0 end-0 px-2">
                                            <i class="ri-more-fill" data-bs-toggle="dropdown" aria-expanded="false"></i>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item nav__link"
                                                        href="{{ route('editar-comentario', $comentario->id) }}">Editar
                                                    </a></li>
                                                <form action="/eliminar-comentario" method="post">
                                                    @method('PUT')
                                                    @csrf

                                                    <input type="hidden" name="comentario" value="{{ $comentario->id }}">
                                                    <li><button type="submit"
                                                            class="dropdown-item nav__link">Eliminar</button></li>

                                                </form>
                                            </ul>
                                        </div>
                                    @endif
                                @endif


                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-end">
                                        <i class="ri-user-3-line"></i>
                                        <h6 class="px-2 text-capitalize">
                                            {{ $comentario->usuario->nombre . ' ' . $comentario->usuario->apellido }}</h6>
                                    </div>
                                    <div class="text-body-secondary p-5">{{ $comentario->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <?php $parrafos = explode("\n", $comentario->cuerpo); ?>
                                @foreach ($parrafos as $parrafo)
                                    @if (trim($parrafo) != '')
                                        <p class="text-break">{{ $parrafo }}</p>
                                    @endif
                                @endforeach

                            </div>
                        @endif
                    @endforeach
                @else
                @endif

            </div>
        </section>
    </div>

@endsection
