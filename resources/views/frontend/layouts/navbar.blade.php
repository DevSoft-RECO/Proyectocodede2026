<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="logo">
                        <img src="{{ asset('frontend/assets/images/gob.webp') }}" alt="Logo Gobernación">
                    </a>
                    
                    <!-- Menú -->
                    <ul class="nav">
                        <li><a href="" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                        <li><a href="{{ url('login') }}">Iniciar Sesión</a></li>
                    </ul>   
                    
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>