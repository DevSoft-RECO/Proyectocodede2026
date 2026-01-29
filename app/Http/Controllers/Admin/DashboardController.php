<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Fondo;

class DashboardController extends Controller
{
public function dashboard()
{
    // 1. Gráfica de Fondos (Igual)
    $proyectosPorFondo = Proyecto::with('fondo')
        ->selectRaw('fondo_id, COUNT(*) as total')
        ->groupBy('fondo_id')
        ->get();

    $fondosConConteo = $proyectosPorFondo->map(function ($item) {
        return [
            'nombre' => $item->fondo ? $item->fondo->nombre : 'Sin fondo',
            'total' => $item->total,
        ];
    });

    $totalProyectos = Proyecto::count();

    // --- NUEVO: CONTADOR DE PROYECTOS CULMINADOS (100%) ---
    // Contamos proyectos que tengan exactamente 19 etapas en estado 3 (completado)
    $totalCulminados = Proyecto::whereHas('etapas', function ($query) {
        $query->where('estado_id', 3);
    }, '=', 19)->count(); 


    // 2. Lista de Seguimiento Reciente (Igual)
    $proyectos = Proyecto::with(['etapas', 'municipio'])
        ->orderBy('updated_at', 'desc')
        ->take(10)
        ->get();

    // 3. Municipios (Igual)
    $municipiosConProyectos = Proyecto::selectRaw('municipio_id, COUNT(*) as total')
        ->groupBy('municipio_id')
        ->orderByDesc('total')
        ->with('municipio')
        ->get();

    // 4. Proyectos con mayor avance (MODIFICADO)
    $proyectosConAvance = Proyecto::with(['fondo', 'municipio'])
        ->get()
        ->map(function ($proyecto) {
            // Tu lógica de cálculo: 19 etapas es el 100%
            $etapasCompletas = $proyecto->etapas->where('estado_id', 3)->count();
            $progreso = ($etapasCompletas / 19) * 100;
            $proyecto->progreso = round($progreso, 1);
            return $proyecto;
        })
        ->reject(function ($proyecto) {
            return $proyecto->progreso >= 100; // <--- AQUÍ ESTÁ EL TRUCO: Sacamos los de 100%
        })
        ->sortByDesc('progreso') // Ordenamos los que quedan (ej: 99%, 95%...)
        ->take(10); // Tomamos el top 10 de los pendientes

    // No olvides pasar la variable $totalCulminados a la vista
    return view('admin.dashboard', compact(
        'fondosConConteo', 
        'totalProyectos', 
        'proyectos', 
        'municipiosConProyectos', 
        'proyectosConAvance',
        'totalCulminados' // <--- Nueva variable
    ));
}
}