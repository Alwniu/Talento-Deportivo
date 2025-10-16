@extends('app')

@section('titulo', 'Contáctanos')

@section('contenido')

    <section class="content-header" style="--bg-img:url('{{ asset('img/bg.png') }}')">
        <h2>@yield('titulo')</h2>
    </section>
    <div class="row m-1">
        <div class="col-12">
            <article id="" class=" container contacto">
                <div class="row text-center py-5">
                    <div class="col">
                        <i class="ri-phone-fill"></i>
                        <h3>TELÉFONOS</h3>
                        <p>0412-1018831</p>
                    </div>

                    <div class="col">
                        <i class="ri-map-pin-line"></i>
                        <h3>DIRECCIÓN</h3>
                        <p>Polideportivo, Maturín 6201, Monagas</p>
                    </div>

                    <div class="col">
                        <i class="ri-mail-line"></i>
                        <h3>EMAIL</h3>
                        <p>talentodeportivo680@gmail.com</p>
                    </div>
                </div>

                <div class="row my-5 text-center">
                    <div class="col-12 mb-5 col-lg-12">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3789.541227834503!2d-63.166698995468984!3d9.745607277656456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c3341532f70324f%3A0xba9ed647b475aa36!2sLTD%20Monagas!5e0!3m2!1ses-419!2sve!4v1751766931952!5m2!1ses-419!2sve" width="80%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </article>
        </div>
    </div>

@endsection
