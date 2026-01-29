<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión | Gestión de Proyectos</title>
    
    <link rel="preconnect" href="{{ url('/') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/logos/escudo.png') }}" />
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Georgia&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* CSS Mínimo para scrollbars y fuente base */
        body { 
            background-color: #f5f7fa; 
            font-family: 'Inter', sans-serif;
        }
        .font-serif { font-family: 'Georgia', serif; }
    </style>
</head>

<body class="antialiased h-screen overflow-hidden text-gray-800">

    <div id="loading" class="fixed inset-0 z-[100] flex items-center justify-center bg-[#142858] transition-opacity duration-500">
        <div class="w-2/5 max-w-[300px]">
            <img src="{{ asset('assets/images/logos/introoptimize.webp') }}" 
                 alt="Cargando..." 
                 class="w-full h-auto animate-[pulse_2s_cubic-bezier(0.4,0,0.6,1)_infinite]">
        </div>
    </div> 

    <div class="flex min-h-screen">
        
        <div class="w-full md:w-1/2 flex items-center justify-center bg-white relative z-10 p-6">
            <div class="w-full max-w-lg">
                
                <div class="relative p-[2px] rounded-xl bg-gradient-to-r from-cyan-400 to-[#0080ff] shadow-2xl">
                    <div class="bg-white rounded-[10px] p-8 md:p-10 relative">
                        
                        <div class="text-center mb-8">
                            <img src="{{ asset('assets/images/logos/gob.png') }}" class="w-48 mx-auto mb-4" alt="Gobierno">
                            <h3 class="font-serif text-2xl text-[#142858] uppercase tracking-widest mb-1">Bienvenido</h3>
                            <p class="text-gray-400 text-xs uppercase tracking-wide">Sistema de Seguimiento de Proyectos</p>
                        </div>

                        <div class="mb-4">
                            <x-alerts.flash />
                        </div>

                        <form action="{{ route('auth_login') }}" method="post" class="space-y-6">
                            {{ csrf_field() }}
                            
                            <div>
                                <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Usuario o Email</label>
                                <input type="email" name="email" id="email" required autocomplete="username"
                                       placeholder="nombre@correo.com"
                                       class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:bg-white focus:border-[#0080ff] focus:ring-4 focus:ring-[#0080ff]/10 focus:outline-none transition-all duration-200">
                            </div>

                            <div>
                                <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Contraseña</label>
                                <input type="password" name="password" id="password" required autocomplete="current-password"
                                       placeholder="••••••••"
                                       class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:bg-white focus:border-[#0080ff] focus:ring-4 focus:ring-[#0080ff]/10 focus:outline-none transition-all duration-200">
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <input type="checkbox" name="remember" id="rememberMe" 
                                           class="h-4 w-4 text-[#0080ff] focus:ring-[#0080ff] border-gray-300 rounded cursor-pointer">
                                    <label for="rememberMe" class="ml-2 block text-sm text-gray-500 cursor-pointer">
                                        Recordarme
                                    </label>
                                </div>
                                <a href="{{ route('home') }}" class="text-sm font-bold text-[#0080ff] hover:text-[#142858] transition-colors">
                                    Ir al Portal
                                </a>
                            </div>

                            <button type="submit" 
                                    class="w-full py-3 px-4 bg-[#0080ff] hover:bg-[#142858] text-white font-bold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 uppercase tracking-wider text-sm">
                                Iniciar Sesión
                            </button>
                        </form>

                        <div class="mt-8 text-center">
                            <p class="text-[10px] text-gray-400 leading-relaxed">
                                &copy; {{ date('Y') }} Gobierno de la República.<br>Todos los derechos reservados.
                            </p>
                        </div>
                    </div>
                </div>
                </div>
        </div>

        <div class="hidden md:block md:w-1/2 relative bg-[#142858] overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-[#142858]/80 to-[#0080ff]/30 z-10 pointer-events-none"></div>
            
            <video autoplay muted playsinline poster="{{ asset('assets/images/logos/escudo.png') }}" 
                   class="absolute inset-0 w-full h-full object-cover opacity-90">
                <source src="{{ asset('assets/images/auth/arqui.webm') }}" type="video/webm">
            </video>
        </div>

    </div>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loading');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }
        });
    </script>
</body>
</html>