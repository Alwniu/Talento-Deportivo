@extends('app')

@section('titulo', 'Símbolos Institucionales')

@section('contenido')

<section class="content-header" style="--bg-img:url('{{asset('img/bg.png')}}')">
    <h2>Símbolos Institucionales</h2>
</section>
<div class="row m-1 justify-content-around">
    <div class="col-12 col-md-5">
        <article id="sesionResena" class="sesion-resena container">
            <i class="ri-honour-line"></i>
            <h3>Himno del Deporte</h3>
            <div class="text-center pt-4">
                <span>Coro</span>
                <p>
                    De la flecha de Paria a Occidente <br> y del Mar a las selvas del sur, <br> impetuoso el brazo y la frente <br> pide sol nuestra audaz juventud.
                </p>
                <span>I</span>
                <p>
                    De legiones al fuego templadas <br> heredamos la recia emoción, <br> ayer fueron altivas jornadas <br> las gargantas llegaban al sol... <br> Y hoy en verdes alfombras surcadas, <br> por estruendo de olímpico ardor, <br> frente a hidalgas o rudas miradas <br> Venezuela levanta su voz.
                </p>
                <span>II</span>
                <p>
                    Cuando en vuelo de paz y deporte <br> nos escuchan las cumbres pasar, <br> y de tierras Caribes al norte <br> los estadios encienden su faz. <br> Tras la erguida palabra del himno, <br> al calor de la seda inmortal, <br> verá el mundo con mágico signo <br> nuestra fuerza del pueblo triunfar.
                </p>
            </div>
        </article>
    </div>
    <div class="col-12 col-md-5">
        <article id="sesionResena" class="sesion-resena container">
            <i class="ri-shield-line"></i>
            <h3>Escudo</h3>
            <div class="text-center pt-4">
                <img src="{{asset('img/logo.png')}}" alt="">
            </div>
        </article>
    </div>
</div>
    
@endsection