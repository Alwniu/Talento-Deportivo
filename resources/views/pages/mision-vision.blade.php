@extends('app')

@section('titulo', 'Misión y Visión')

@section('contenido')

<section class="content-header" style="--bg-img:url('{{asset('img/bg.png')}}')">
    <h2>@yield('titulo')</h2>
</section>
<div class="row m-1 justify-content-around">
    <div class="col-12 col-md-5">
        <article id="sesionResena" class="sesion-resena container">
            <i class="ri-presentation-fill"></i>
            <h3>Misión</h3>
            <div class="content">
                <p>
                    La misión consiste en asegurar el progreso técnico y deportivo en disciplinas específicas, así como proporcionar una educación académica de alta calidad para niños, niñas y adolescentes. El objetivo es garantizar una reserva humana de alto rendimiento a corto, mediano y largo plazo con la finalidad de contribuir a la formación de selecciones deportivas a nivel estatal y nacional
                </p>
            </div>
        </article>

        <article id="sesionResena" class="sesion-resena container">
            <i class="ri-medal-line"></i>
            <h3>Visión</h3>
            <div class="content">
                <p>
                    La visión implica asegurar un desarrollo académico de excelencia para los atletas con perspectivas de alto rendimiento deportivo en el futuro.
                </p>
            </div>
        </article>
    </div>
    <div class="col-md-4">
        <aside class="container">
            <img src="{{asset('img/foto-7.jpg')}}" class="rounded-5 shadow-sm" alt="">
            <br>
            <img src="{{asset('img/foto-8.jpg')}}" class="rounded-5 shadow-sm" alt="">
        </aside>
    </div>
</div>

@endsection