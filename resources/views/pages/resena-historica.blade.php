@extends('app')

@section('titulo', 'Reseña Histórica')

@section('contenido')

<section class="content-header" style="--bg-img:url('{{asset('img/bg.png')}}')">
    <h2>Reseña Histórica</h2>
</section>
<div class="row m-1 justify-content-around">
    <div class="col-12 col-md-6">
        <article id="sesionResena" class="sesion-resena container">
            <i class="ri-honour-line"></i>
            <h3>Historia del Liceo Talento Deportivo "Jesus Heredia"</h3>
            <div class="content">
                <p>
                    La Escuela de Talento Deportivo fue fundada el 24 de enero de 2004, bajo la dirección del Profesor Hermes Villaroel. En sus inicios, se ubicó en La Manga, Maturín, en una estructura tipo casa, admitiendo solo estudiantes de primer año con una matrícula de 60 atletas distribuidos en tres aulas. Las disciplinas deportivas iniciales incluyeron Atletismo, Lucha, Judo, Esgrima, Gimnasia, Ajedrez y Levantamiento de Pesas.
                </p>
                <p>
                    Después de un año, el Ministerio de Educación no renovó el contrato de alquiler, y la escuela se trasladó a la pista de atletismo del Complejo Polideportivo de Maturín. Con la renuncia del Prof. Hermes Villaroel, el Prof. Lino Lira asumió la dirección y gestionó un convenio con el privado Rómulo Gallegos para utilizar sus instalaciones. Sin embargo, debido a problemas con la propiedad, la escuela se vio obligada a abandonar el lugar abruptamente, llevando a los estudiantes a la intemperie en la pista de ciclismo del Polideportivo.
                </p>
                <p>
                    Con la ayuda de la gobernación y el personal de cultura, se obtuvo una nueva infraestructura en Guacharín, que anteriormente había sido una cafetería para los Primeros Juegos Nacionales del Estado Monagas en 1982. Bajo la dirección del Prof. Victor Velásquez, se acondicionó el lugar y se enviaron solicitudes a diversas instancias para mejorar las instalaciones.
                </p>

                <p>
                    A pesar de los desafíos, la escuela perseveró durante los primeros 10 años, luchando por su reconocimiento como institución educativa y deportiva. Varios directores, incluyendo a Prof. Leonardo Ruiz, Prof. Alexis Rendón, Prof. Domingo Carrera, Prof. Jesús Rodríguez y el Prof. Nelson González, contribuyeron al desarrollo de la escuela.
                </p>

                <p>
                    Gracias a las constantes peticiones de material deportivo, la escuela fue dotada gradualmente de los recursos necesarios. Además, se logró la obtención de las Villas Olímpicas del estado en 2017, tras una lucha que comenzó en 2015, permitiendo así un crecimiento significativo de la institución.
                </p>
            </div>
        </article>
    </div>
    <div class="col-md-4">
        <aside class="container">
            <img src="{{asset('img/foto-4.jpg')}}" class="rounded-5 shadow-sm" alt="">
            <br>
            <img src="{{asset('img/foto-5.jpg')}}" class="rounded-5 shadow-sm" alt="">
            <br>
            <img src="{{asset('img/foto-6.jpg')}}" class="rounded-5 shadow-sm" alt="">
        </aside>
    </div>
</div>

@endsection