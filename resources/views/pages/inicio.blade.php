@extends('app')

@section('titulo', 'Inicio')

@section('contenido')

    <!-- banner section end -->
    <section class="banner_section" style="--bg-img:url('{{ asset('img/foto-1.jpg') }}')">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-11 col-md-7 col-lg-5 bg-secondary-subtle banner_content">
                    <h2 class="banner_titulo">Liceo de Talento Deportivo</h2>
                    <p class="banner_text">¡Bienvenidos a nuestra Institución! Nos dedicamos al desarrollo de deportistas de
                        alto rendimiento en diversas disciplinas. Nuestro objetivo es formar atletas integrales y preparados
                        para competir a nivel nacional e internacional.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- banner section end -->

    <!-- about  section start -->
    <section class="about_section">
        <div class="container">
            <div class="row justify-content-lg-end justify-content-center ab_content">
                <div class="col-lg-6 ab_content_2 p-0" style="--bg-img:url('{{ asset('img/foto-2.jpg') }}')">
                    <img src="{{ asset('img/foto-2.jpg') }}" class="d-lg-none" alt="">
                </div>
                <div class="col-11 col-lg-6 bg-white ab_content_1 p-3">
                    <h2 class="u-text-1"> ¿QUIENES SOMOS?</h2>
                    <p class="u-text u-text-2">Somos una institución que fusiona la excelencia académica con el espíritu
                        deportivo, formando individuos completos y preparados para enfrentar cualquier desafío. Nuestro
                        compromiso es impulsar el desarrollo integral de nuestros estudiantes, fomentando el tabajo en
                        equipo, la disciplina y la superación personal.</p>
                    <a href="{{ route('resena-historica') }}">Continuar leyendo</a>
                </div>
            </div>
        </div>
    </section>
    <!-- about  section end -->

    <!-- PREFER  section start -->
    <section class="container">
        <div class="row align-items-center justify-content-center py-5">
            <div class="col-11 col-lg-6">
                <h2 class="u-text-1"> ¿POR QUÉ PREFERIRNOS?</h2>
                <hr>
                <div class="d-flex align-items-center">
                    <div class="py-3 px-4 m-3 bg-secondary-subtle rounded-circle d-none d-md-block">
                        <i class="ri-open-arm-line u-text-2"></i>
                    </div>
                    <p class="u-text u-text-2">Podrás desarrollar tus habilidades y potencial en un ambiente de
                        exelencia, respeto y diversidad.</p>
                </div>
                <div class="d-flex align-items-center">
                    <div class="py-3 px-4 m-3 bg-secondary-subtle rounded-circle d-none d-md-block">
                        <i class="ri-team-line u-text-2"></i>
                    </div>
                    <p class="u-text u-text-2">Contamos con un equipo de profesionales altamente capacitados y comprometidos
                        con el éxito académico y deportivo de nuestro estudiantes.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('img/foto-3.jpg') }}" class="" alt="">
            </div>
        </div>
    </section>
    <!-- PREFER  section end -->


@endsection
