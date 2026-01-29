<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use App\Models\Proyecto;
use App\Models\ProyectoEtapa;
use App\Models\EstadoEtapa;


class SeguimientoController extends Controller
{

    public function inicializar($proyectoId)
{
    $proyecto = Proyecto::findOrFail($proyectoId);

    // Evita duplicar etapas
    if (ProyectoEtapa::where('proyecto_id', $proyectoId)->exists()) {
        return redirect()->back()->with('error', 'El seguimiento ya fue inicializado.');
    }

    // Obtiene todas las etapas maestras
    $catalogoEtapas = \App\Models\CatalogoEtapa::orderBy('orden')->get();

    foreach ($catalogoEtapas as $etapa) {
        ProyectoEtapa::create([
            'proyecto_id' => $proyectoId,
            'catalogo_etapa_id' => $etapa->id,
            'estado_id' => 4, // Estado inicial por defecto
            'observacion' => null, // Institución como observación inicial
            'usuario_id' => auth()->id(),
            'fecha_modificacion' => now(),
        ]);
    }

    return redirect()->back()->with('success', 'Seguimiento inicializado correctamente.');
}

public function index($proyectoId)
{
    $proyecto = Proyecto::findOrFail($proyectoId);

    $etapas = ProyectoEtapa::with('catalogoEtapa', 'estado')
                            ->where('proyecto_id', $proyectoId)
                            ->orderBy('catalogo_etapa_id')
                            ->get();

    return view('admin.seguimientos.seguimiento', compact('proyecto', 'etapas'));
}

// public function edit(ProyectoEtapa $etapa)
// {
//     $estadoEtapas = EstadoEtapa::all();

//     return view('admin.seguimientos.edit', compact('etapa', 'estadoEtapas'));
// }

public function edit(ProyectoEtapa $etapa)
{
    $permiso = 'editar etapa ' . $etapa->catalogoEtapa->orden;

    if (!auth()->user()->can($permiso)) {
        abort(403, 'No tienes permiso para editar esta etapa.');
    }

    $estadoEtapas = EstadoEtapa::all();
    return view('admin.seguimientos.edit', compact('etapa', 'estadoEtapas'));
}


public function update(Request $request, ProyectoEtapa $etapa)
{
    $permiso = 'editar etapa ' . $etapa->catalogoEtapa->orden;

    if (!auth()->user()->can($permiso)) {
        abort(403, 'No tienes permiso para actualizar esta etapa.');
    }
    $cambios = [];

    if ($request->estado_id != $etapa->estado_id) {
        $cambios['estado'] = $etapa->estado_id . ' → ' . $request->estado_id;
        $etapa->estado_id = $request->estado_id;
    }

    if ($request->observacion != $etapa->observacion) {
        $cambios['observacion'] = $etapa->observacion . ' → ' . $request->observacion;
        $etapa->observacion = $request->observacion;
    }

    $etapa->fecha_modificacion = now();
    $etapa->usuario_id = auth()->id();
    $etapa->save();

    // Guardar en historial
    if (!empty($cambios)) {
        \App\Models\HistorialEtapa::create([
            'proyecto_etapa_id' => $etapa->id,
            'usuario_id' => auth()->id(),
            'accion' => 'Actualización de etapa',
            'cambios' => $cambios,
        ]);
    }

    return redirect()->route('admin.proyectos.seguimiento', $etapa->proyecto_id)
                     ->with('success', 'Etapa actualizada correctamente.');
}


        
}
