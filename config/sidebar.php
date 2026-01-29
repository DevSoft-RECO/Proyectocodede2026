<?php

return [
    [
        'type' => 'title',
        'title' => 'Inicio',
    ],
    [
        'type' => 'link',
        'title' => 'Dashboard',
        'route' => 'admin.dashboard',
        'icon' => 'dashboard.ico',
    ],
    [
        'type' => 'title',
        'title' => 'Páginas',
    ],
    [
        'type' => 'dropdown',
        'title' => 'Admin',
        'icon' => 'user.gif',
        'permission' => 'Config Usuarios', // Permiso para todo el dropdown
        'items' => [
            [
                'title' => 'Usuarios',
                'route' => 'admin.usuarios.index',
                'icon' => 'user.png',

            ],
            [
                'title' => 'Roles',
                'route' => 'admin.roles.index',
                'icon' => 'role.png',

            ],
            [
                'title' => 'Permisos',
                'route' => 'admin.permisos.index',
                'icon' => 'permiso.png',

            ],
        ],
    ],
    [
        'title' => 'Proyectos',
        'icon' => 'project.gif',
        'type' => 'dropdown',
        'items' => [
            [
                'title' => 'Proyectos lista',
                'route' => 'admin.proyectos.index',
                'icon' => 'ordinarios.gif',

            ],
            [
                'type' => 'link',
                'title' => 'Crear Proyectos',
                'route' => 'admin.proyectos.create',
                'icon' => 'proyecto.png',
                'permission' => 'Crear Proyectos'
            ],
        ],
    ],
    [
        'title' => 'Seguimiento',
        'icon' => 'gps2.gif',
        'type' => 'dropdown',

        'items' => [
            [
                'title' => 'Buscar Proyecto',
                'route' => 'admin.seguimiento.form',
                'icon' => 'gps.gif',

            ],
        ],
    ],
        [
        'title' => 'Reportes',
        'icon' => 'reporte.png',
        'type' => 'dropdown',

        'items' => [
            [
                'title' => 'Generar Reportes',
                'route' => 'admin.reportes.index',
                'icon' => 'reporte1.png',

            ],
        ],
    ],
    [
        'type' => 'title',
        'title' => 'Ajustes Generales',
    ],

    // --- AQUÍ AGREGAMOS EL PERFIL ---
    [
        'type' => 'link',
        'title' => 'Perfil',
        'route' => 'admin.usuarios.edit', // La ruta que pide ID
        'icon' => 'perfil.gif', // Asegúrate que este icono exista en tu carpeta
        'permission' => 'editar perfil', // Agregamos el permiso
        'dynamic_id' => true, // <--- ESTA ES LA CLAVE: Indica que requiere Auth::id()
    ],
    [
        'type' => 'logout',
        'title' => 'Cerrar Sesión',
        'route' => 'logout',
        'icon' => 'logout.gif',
    ],
];