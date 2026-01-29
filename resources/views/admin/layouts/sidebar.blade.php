<aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <a href="{{ url('admin/dashboard') }}" class="navbar-brand d-flex align-items-center gap-2">
            <div class="logo-main">
                <div class="logo-normal">
                    <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40" alt="Logo">
                </div>
                <div class="logo-mini">
                    <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40" alt="Mini Logo">
                </div>
            </div>
            <h4 class="logo-title mb-0">ObraX</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            @php $menuItems = config('sidebar'); @endphp
            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                @foreach ($menuItems as $item)
                    
                    {{-- LÓGICA 1: TITULOS --}}
                    @if ($item['type'] === 'title')
                        <li class="nav-item static-item">
                            <a class="nav-link static-item disabled" href="#">
                                <span class="default-icon">{{ $item['title'] }}</span>
                                <span class="mini-icon">{{ $item['title'] }}</span>
                            </a>
                        </li>

                    {{-- LÓGICA 2: LINKS SIMPLES (CORREGIDA) --}}
                    @elseif ($item['type'] === 'link')
                        @php
                            // 1. Definir si es Super Admin (para que no lo bloquee la falta de permisos explícitos)
                            // Asegúrate de que el string 'Super Admin' sea exactamente como se llama tu rol en la BD
                            $isSuperAdmin = auth()->user()->hasRole('Super Admin'); 

                            // 2. Verificar Permisos
                            // La lógica es: Si el item pide permiso Y el usuario NO es Super Admin Y NO tiene el permiso -> Salta (Oculta)
                            if (isset($item['permission']) && !$isSuperAdmin && !auth()->user()->can($item['permission'])) {
                                continue; 
                            }

                            // 3. Calcular parámetros de ruta (para el ID dinámico)
                            $routeParams = [];
                            // Si la ruta requiere un ID dinámico (como editar perfil), se lo pasamos
                            if (isset($item['dynamic_id']) && $item['dynamic_id']) {
                                $routeParams = Auth::id();
                            }
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link {{ Route::is($item['route']) ? 'active' : '' }}" 
                            href="{{ route($item['route'], $routeParams) }}">
                                <i class="icon">
                                    {{-- Verifica que la imagen exista en public/assets/images/icons/ --}}
                                    <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                </i>
                                <span class="item-name">{{ $item['title'] }}</span>
                            </a>
                        </li>

                    {{-- LÓGICA 3: DROPDOWNS --}}
                    @elseif ($item['type'] === 'dropdown')
                        @php
                            $collapseId = Str::slug($item['title']);
                            $isSuperAdmin = auth()->user()->hasRole('Super Admin');
                            
                            // Lógica específica de permisos para padres
                            $hasPermission = true;
                            if (isset($item['permission']) && !auth()->user()->can($item['permission']) && !$isSuperAdmin) {
                                $hasPermission = false;
                            }
                            
                            // Hardcode específico que tenías (puedes pasarlo al config si quieres limpiar más)
                            if ($item['title'] === 'Admin') {
                                $hasAdminPermission = auth()->user()->can('Config Usuarios');
                                if (!$isSuperAdmin && !$hasAdminPermission) $hasPermission = false;
                            }

                            if (!$hasPermission) continue;
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="false" aria-controls="{{ $collapseId }}">
                                <i class="icon">
                                    <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                </i>
                                <span class="item-name">{{ $item['title'] }}</span>
                                <i class="right-icon">
                                    <svg class="icon-18" xmlns="http://www.w3.org/2000/svg" width="18" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </i>
                            </a>
                            <ul class="sub-nav collapse" id="{{ $collapseId }}" data-bs-parent="#sidebar-menu">
                                @foreach ($item['items'] as $subItem)
                                    @php
                                        if (isset($subItem['permission']) && !auth()->user()->can($subItem['permission']) && !$isSuperAdmin) continue;
                                        
                                        // Tu lógica hardcoded original
                                        $hasSegeplanPermission = auth()->user()->can('Crear Proyectos');
                                        if ($subItem['title'] === 'Crear Proyectos' && !($isSuperAdmin || $hasSegeplanPermission)) continue;
                                    @endphp
                                    <li class="nav-item">
                                        <a class="nav-link {{ Route::is($subItem['route']) ? 'active' : '' }}" href="{{ route($subItem['route']) }}">
                                            <i class="icon">
                                                <img src="{{ asset('assets/images/icons/' . $subItem['icon']) }}" class="icon-20">
                                            </i>
                                            <span class="item-name">{{ $subItem['title'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>

                    {{-- LÓGICA 4: LOGOUT --}}
                    @elseif ($item['type'] === 'logout')
                        <li class="nav-item">
                            <form method="POST" action="{{ route($item['route']) }}">
                                @csrf
                                <button type="submit" class="nav-link btn w-100 text-start" style="background: none; border: none; padding-left: 1rem;">
                                    <i class="icon">
                                        <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                    </i>
                                    <span class="item-name">{{ $item['title'] }}</span>
                                </button>
                            </form>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside>

{{-- <aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all ">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="{{ url('admin/dashboard') }}" class="navbar-brand">
            <div class="logo-main">
                <div class="logo-normal">
                    <i class="icon">
                        <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40">
                    </i>
                </div>
                <div class="logo-mini">
                    <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40">
                </div>
            </div>
            <h4 class="logo-title">ObraX</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            @php
                $menuItems = config('sidebar');
            @endphp

            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                @foreach ($menuItems as $item)
                    @if ($item['type'] === 'title')
                        <li class="nav-item static-item">
                            <a class="nav-link static-item disabled" href="#" tabindex="-1">
                                <span class="default-icon">{{ $item['title'] }}</span>
                                <span class="mini-icon">{{ $item['title'] }}</span>
                            </a>
                        </li>

                    @elseif ($item['type'] === 'link')
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is($item['route']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                <i class="icon">
                                    <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                </i>
                                <span class="item-name">{{ $item['title'] }}</span>
                            </a>
                        </li>

                        @elseif ($item['type'] === 'dropdown')
                        @php
                            $collapseId = Str::slug($item['title']);
                            $isSuperAdmin = auth()->user()->hasRole('Super Admin');
                            $hasAdminPermission = auth()->user()->can('Config Usuarios');
                            $hasSegeplanPermission = auth()->user()->can('Crear Proyectos');
                    
                            // Condición para ocultar el dropdown "Admin" si no tiene permiso ni es Super Admin
                            if ($item['title'] === 'Admin' && !($isSuperAdmin || $hasAdminPermission)) {
                                continue;
                            }
                        @endphp
                    
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="false">
                                <i class="icon">
                                    <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                </i>
                                <span class="item-name">{{ $item['title'] }}</span>
                                <i class="right-icon">
                                    <svg class="icon-18" xmlns="http://www.w3.org/2000/svg" width="18" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </i>
                            </a>
                            <ul class="sub-nav collapse" id="{{ $collapseId }}" data-bs-parent="#sidebar-menu">
                                @foreach ($item['items'] as $subItem)
                                    @php
                                        // Validar permisos para items específicos del dropdown
                                        if (isset($subItem['permission'])) {
                                            if (!auth()->user()->can($subItem['permission']) && !$isSuperAdmin) {
                                                continue;
                                            }
                                        }
                                        
                                        // Validación específica para "Crear Proyectos"
                                        if ($subItem['title'] === 'Crear Proyectos' && !($isSuperAdmin || $hasSegeplanPermission)) {
                                            continue;
                                        }
                                    @endphp
                                    
                                    <li class="nav-item">
                                        <a class="nav-link {{ Route::is($subItem['route']) ? 'active' : '' }}" href="{{ route($subItem['route']) }}">
                                            <i class="icon">
                                                <img src="{{ asset('assets/images/icons/' . $subItem['icon']) }}" class="icon-20">
                                            </i>
                                            <span class="item-name">{{ $subItem['title'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>

                    @elseif ($item['type'] === 'logout')
                        <li class="nav-item">
                            <form method="POST" action="{{ route($item['route']) }}">
                                @csrf
                                <button type="submit" class="nav-link btn w-100 text-start" style="background: none; border: none; padding-left: 1rem;">
                                    <i class="icon">
                                        <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                    </i>
                                    <span class="item-name">{{ $item['title'] }}</span>
                                </button>
                            </form>
                        </li>
                    @endif
                @endforeach

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.usuarios.edit') ? 'active' : '' }}" href="{{ route('admin.usuarios.edit', Auth::id()) }}">
                            <i class="icon">
                                <img src="{{ asset('assets/images/icons/perfil.gif') }}" class="icon-20">
                            </i>
                            <span class="item-name">Perfil</span>
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside> --}}

{{-- <aside class="sidebar sidebar-default sidebar-white sidebar-base navs-rounded-all">
    <div class="sidebar-header d-flex align-items-center justify-content-start">
        <a href="{{ url('admin/dashboard') }}" class="navbar-brand">
            <div class="logo-main">
                <div class="logo-normal">
                    <i class="icon">
                        <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40">
                    </i>
                </div>
                <div class="logo-mini">
                    <img src="{{ asset('assets/images/logos/escudo.png') }}" class="icon-40">
                </div>
            </div>
            <h4 class="logo-title">P Seguimiento</h4>
        </a>
        <div class="sidebar-toggle" data-toggle="sidebar" data-active="true">
            <i class="icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M4.25 12.2744L19.25 12.2744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.2998 18.2988L4.2498 12.2748L10.2998 6.24976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </i>
        </div>
    </div>

    <div class="sidebar-body pt-0 data-scrollbar">
        <div class="sidebar-list">
            @php
                $menuItems = config('sidebar');
                $user = auth()->user();
                $isSuperAdmin = $user->hasRole('Super Admin');
            @endphp

            <ul class="navbar-nav iq-main-menu" id="sidebar-menu">
                @foreach ($menuItems as $item)
                    @if ($item['type'] === 'title')
                        <li class="nav-item static-item">
                            <a class="nav-link static-item disabled" href="#" tabindex="-1">
                                <span class="default-icon">{{ $item['title'] }}</span>
                                <span class="mini-icon">{{ $item['title'] }}</span>
                            </a>
                        </li>

                    @elseif ($item['type'] === 'link')
                        @php
                            $showItem = $isSuperAdmin || (!isset($item['permission']) || $user->can($item['permission']));
                        @endphp
                        
                        @if($showItem)
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is($item['route']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                    <i class="icon">
                                        <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                    </i>
                                    <span class="item-name">{{ $item['title'] }}</span>
                                </a>
                            </li>
                        @endif

                    @elseif ($item['type'] === 'dropdown')
                        @php
                            $showDropdown = $isSuperAdmin || (!isset($item['permission']) || $user->can($item['permission']));
                            
                            if ($showDropdown) {
                                $collapseId = Str::slug($item['title']);
                                $visibleItems = collect($item['items'])->filter(function($subItem) use ($isSuperAdmin, $user) {
                                    return $isSuperAdmin || (!isset($subItem['permission']) || $user->can($subItem['permission']));
                                })->count();
                                
                                $showDropdown = $visibleItems > 0;
                            }
                        @endphp
                        
                        @if($showDropdown)
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="false">
                                    <i class="icon">
                                        <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                    </i>
                                    <span class="item-name">{{ $item['title'] }}</span>
                                    <i class="right-icon">
                                        <svg class="icon-18" xmlns="http://www.w3.org/2000/svg" width="18" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </i>
                                </a>
                                <ul class="sub-nav collapse" id="{{ $collapseId }}" data-bs-parent="#sidebar-menu">
                                    @foreach ($item['items'] as $subItem)
                                        @php
                                            $showSubItem = $isSuperAdmin || (!isset($subItem['permission']) || $user->can($subItem['permission']));
                                        @endphp
                                        
                                        @if($showSubItem)
                                            <li class="nav-item">
                                                <a class="nav-link {{ Route::is($subItem['route']) ? 'active' : '' }}" href="{{ route($subItem['route']) }}">
                                                    <i class="icon">
                                                        <img src="{{ asset('assets/images/icons/' . $subItem['icon']) }}" class="icon-20">
                                                    </i>
                                                    <span class="item-name">{{ $subItem['title'] }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @endif

                    @elseif ($item['type'] === 'logout')
                        <li class="nav-item">
                            <form method="POST" action="{{ route($item['route']) }}">
                                @csrf
                                <button type="submit" class="nav-link btn w-100 text-start" style="background: none; border: none; padding-left: 1rem;">
                                    <i class="icon">
                                        <img src="{{ asset('assets/images/icons/' . $item['icon']) }}" class="icon-20">
                                    </i>
                                    <span class="item-name">{{ $item['title'] }}</span>
                                </button>
                            </form>
                        </li>
                    @endif
                @endforeach

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.usuarios.edit') ? 'active' : '' }}" href="{{ route('admin.usuarios.edit', Auth::id()) }}">
                            <i class="icon">
                                <img src="{{ asset('assets/images/icons/perfil.gif') }}" class="icon-20">
                            </i>
                            <span class="item-name">Perfil</span>
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
    <div class="sidebar-footer"></div>
</aside> --}}

