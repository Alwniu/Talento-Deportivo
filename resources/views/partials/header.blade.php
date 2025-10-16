<!--==================== HEADER ====================-->
<header class="header" id="header">
    <nav class="nav container">
        <a href="{{ route('inicio') }}" class="nav__logo">
            <img src="{{ asset('img/logo.png') }}" alt="" width="45">
        </a>

        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{ route('inicio') }}" class="nav__link">Inicio</a>
                </li>

                <li class="nav__item">
                    <a href="{{ route('publicaciones') }}" class="nav__link">Publicaciones</a>
                </li>

                <li class="nav__item dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav__link">Institución<i
                            class="ri-corner-right-down-line"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="{{ route('resena-historica') }}" class="dropdown-item nav__link">Reseña</a>
                        <a href="{{ route('mision-vision') }}" class="dropdown-item nav__link">Misión Visión</a>
                        <a href="{{ route('simbolos-institucionales') }}" class="dropdown-item nav__link">Símbolos</a>
                        <a href="{{ route('enlaces') }}" class="dropdown-item nav__link">Enlaces</a>
                    </div>
                </li>

                <li class="nav__item">
                    <a href="{{ route('contactanos') }}" class="nav__link">Contáctanos</a>
                </li>

            </ul>

            <!-- cerrar -->
            <div class="nav__close" id="nav-close">
                <i class="ri-close-line"></i>
            </div>
        </div>

        <div class="nav__actions">

            <!-- busqueda -->
            <i class="ri-search-line nav__search d-none" id="search-btn"></i>

            <!-- login -->
            @if (Auth::check())
                <li class="nav__item dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav__link"><i class="ri-user-fill"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        @if (Auth::user()->rol == 1)
                            <a href="{{ route('dashboard') }}" class="dropdown-item nav__link">Dashboard</a>
                        @endif
                        <a href="{{ route('editar-perfil') }}" class="dropdown-item nav__link">Editar Perfil</a>
                        <a href="{{ route('salir') }}" class="dropdown-item nav__link">Cerrar Sesión</a>
                    </div>
                </li>
            @else
                <i class="ri-user-line nav__login" id="login-btn"></i>
            @endif

            <!-- boton para moviles -->
            <div class="nav__toggle" id="nav-toggle">
                <i class="ri-menu-line"></i>
            </div>
        </div>
    </nav>
</header>

<!--==================== SEARCH ====================-->
<div class="search" id="search">
    <form action="" class="search__form">
        <i class="ri-search-line search__icon"></i>
        <input type="search" placeholder="¿Qué estás buscando?" class="search__input">
    </form>

    <i class="ri-close-line search__close" id="search-close"></i>
</div>

<!--==================== LOGIN ====================-->
<div class="login" id="login">
    <form action="/entrar-user" method="POST" class="login__form" enctype="multipart/form-data">
        <h2 class="login__title">Inicio de Sesión</h2>

        <div class="login__group">
            <div>
                <label for="email" class="login__label">Usuario/Correo</label>
                <input type="email" placeholder="Escribe tu usuario" id="email" name="email"
                    class="login__input" required>
            </div>

            <div>
                <label for="contrasena" class="login__label">Contraseña</label>
                <input type="password" placeholder="Ingresa tu contraseña" id="contrasena" name="contraseña"
                    class="login__input" required>
            </div>
        </div>

        @csrf
        <div>
            <button type="submit" class="login__button">Entrar</button>
        </div>

        <div>
            <p>¿No estas Registrado? <a id="register-btn" href="{{ route('registrarse') }}">Registrarse</a></p>
        </div>
    </form>

    <i class="ri-close-line login__close" id="login-close"></i>
</div>
