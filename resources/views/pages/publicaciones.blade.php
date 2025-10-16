@extends('app')

@section('titulo', 'Publicaciones')

@section('contenido')

    <section class="content-header" style="--bg-img:url('{{ asset('img/bg.png') }}')">
        <h2>@yield('titulo')</h2>
    </section>
    <div class="row m-1">
        <div class="col-12 col-md-8">
            <article id="sesionNoticia" class="sesion-noticia container">
                <i class="ri-global-line"></i>
                <h3>Noticias</h3>

                <div class="row justify-content-around mt-4">

                    @if (count($publicaciones) > 0)
                        @foreach ($publicaciones as $publicacion)
                            <article class="col-10 col-md-4 mx-1 mb-5 p-0">
                                <div class="card">
                                    <a href="/publicaciones/{{ $publicacion->id }}" class="card_link">
                                        <div class="card__info-hover">
                                            {{-- <i class="ri-heart-3-line"></i>
                                <span class="card__time">100</span> --}}
                                            <div class="card__clock-info">
                                                <i class="ri-time-line"></i>
                                                <span
                                                    class="card__time text-capitalize">{{ $publicacion->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                        <div class="card__img"
                                            style="--bg-img: url('{{ $publicacion->imagen != null ? Storage::url('publicaciones/' . $publicacion->imagen) : '/assets/sinportada.png' }}')">
                                        </div>
                                        <div class="card__img--hover"
                                            style="--bg-img: url('{{ $publicacion->imagen != null ? Storage::url('publicaciones/' . $publicacion->imagen) : '/assets/sinportada.png' }}')">
                                        </div>
                                        <div class="card__info">
                                            @foreach ($publicacion->disciplina()->get() as $disciplina)
                                                <span class="card__category">#{{ $disciplina->nombre }}</span>
                                            @endforeach
                                            <h4 class="card__title">{{ $publicacion->titulo }}</h4>
                                        </div>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                        {!! $publicaciones->appends(request()->query())->links() !!}
                    @else
                        <h5 class="">No se han encontrado
                            publicaciones{{ $query != '' ? ' que cumplan con estos filtros.' : '.' }}</h5>
                    @endif

                </div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <aside id="sesionEventos" class="sesion-eventos container">
                <i class="ri-calendar-event-line"></i>
                <h3>Eventos</h3>
                @if (count($eventos) > 0)
                    @foreach ($eventos as $evento)
                        <div class="row mt-4 justify-content-center">
                            <div class="col-11">
                                <div class="evento">
                                    <p class="px-3 pt-3"><b>Motivo:</b> {{ $evento->motivo }}</p>
                                    <p class="px-3"><b>Lugar:</b> {{ $evento->lugar }}</p>
                                    <div class="pt-3 date d-md-flex align-items-center text-center justify-content-around">
                                        <p><b>Fecha:</b> {{ $evento->fecha }}</p>
                                        <p><b>Hora:</b> {{ $evento->hora }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {!! $eventos->appends(request()->query())->links() !!}
                @else
                    <h5 class="">No se han encontrado
                        Eventos{{ $query != '' ? ' que cumplan con estos filtros.' : '.' }}</h5>
                @endif
            </aside>
        </div>
    </div>

@endsection
