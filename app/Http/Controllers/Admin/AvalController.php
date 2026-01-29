<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Aval;
use App\Models\EstadoAval;
use App\Models\TipoAval;   // <- ESTE FALTABA


class AvalController extends Controller
{

    public function index(Proyecto $proyecto)
{
    $avales = Aval::where('proyecto_id', $proyecto->id)->with('estadoAval')->get();

    return view('admin.avales.index', compact('avales', 'proyecto'));
}


// ahora para pasar los datos de la vista se maneja en seguimeinto publico controller
// public function seguimiento(Proyecto $proyecto)
// {
//     // Cargamos todos los avales de este proyecto con sus relaciones necesarias
//     $avales = Aval::where('proyecto_id', $proyecto->id)
//                     ->with(['tipoAval', 'estadoAval'])
//                     ->get();

//     return view('admin.avales.seguimientoaval', compact('proyecto', 'avales'));
// }




    // Formulario para crear Avales iniciales al Proyecto
    public function create(Proyecto $proyecto)
    {

        {
            $tiposAval = TipoAval::all(); // La lista de tipos de avales que quieres mostrar
            $estadosAval = EstadoAval::all(); // Estados disponibles para el aval

            return view('admin.avales.create', compact('proyecto', 'tiposAval', 'estadosAval'));
        }

    }

        public function asignarAvales(Request $request, Proyecto $proyecto)
        {
            $request->validate([
                'tipo_aval' => 'nullable|array',
                'tipo_aval.*' => 'exists:tipo_avales,id',
            ]);

            $nuevosAvales = $request->input('tipo_aval', []);

            // Definir mapa de permisos según tipo_aval
            $permisosAvales = [
                1 => 'aval-educacion',
                2 => 'aval-salud',
                3 => 'aval-civ',
                4 => 'aval-marn',
                5 => 'aval-conred',
            ];

            // Filtrar avales según permisos del usuario
            $nuevosAvales = array_filter($nuevosAvales, function ($tipoAvalId) use ($permisosAvales) {
                return auth()->user()->can($permisosAvales[$tipoAvalId] ?? '');
            });

            // Proceso igual al actual
            $avalesActuales = Aval::where('proyecto_id', $proyecto->id)->pluck('tipo_aval')->toArray();

            $avalesAEliminar = array_diff($avalesActuales, $nuevosAvales);
            if (!empty($avalesAEliminar)) {
                Aval::where('proyecto_id', $proyecto->id)
                    ->whereIn('tipo_aval', $avalesAEliminar)
                    ->delete();
            }

            $avalesANuevosAgregar = array_diff($nuevosAvales, $avalesActuales);
            foreach ($avalesANuevosAgregar as $tipoAvalId) {
                Aval::create([
                    'proyecto_id' => $proyecto->id,
                    'tipo_aval' => $tipoAvalId,
                    'estado_id' => 1,
                    'observaciones' => null,
                    'archivo' => null,
                ]);
            }

            return redirect()->route('admin.proyectos.avales.index', $proyecto->id)
                            ->with('success', 'Avales actualizados correctamente.');
        }





        public function edit(Proyecto $proyecto, Aval $avale)
        {
            $permisosAvales = [
                1 => 'aval-educacion',
                2 => 'aval-salud',
                3 => 'aval-civ',
                4 => 'aval-marn',
                5 => 'aval-conred',
            ];

            $tipoAval = $avale->tipo_aval;

            // Validar permiso
            if (!auth()->user()->can($permisosAvales[$tipoAval] ?? '')) {
                abort(403, 'No tienes permiso para editar este aval.');
            }

            $estadoAvales = EstadoAval::all();

            return view('admin.avales.edit', [
                'proyecto' => $proyecto,
                'aval' => $avale,
                'estadoAvales' => $estadoAvales,
            ]);
        }

    public function update(Request $request, Proyecto $proyecto, Aval $avale)
    {
        // Mapeo tipo_aval => permiso correspondiente
        $permisosAvales = [
            1 => 'aval-educacion',
            2 => 'aval-salud',
            3 => 'aval-civ',
            4 => 'aval-marn',
            5 => 'aval-conred',
        ];

        $tipoAval = $avale->tipo_aval;

        // Validar permiso
        if (!auth()->user()->can($permisosAvales[$tipoAval] ?? '')) {
            abort(403, 'No tienes permiso para editar este aval.');
        }

        // Validar datos
        $request->validate([
            'estado_id' => 'required|exists:estado_avales,id',
            'observaciones' => 'nullable|string',
            'archivo' => 'nullable|file|mimes:pdf,docx,excel,jpg,png,jpeg|max:2048',
        ]);

        $avale->estado_id = $request->estado_id;
        $avale->observaciones = $request->observaciones;

        // Procesar y guardar el archivo en public/uploads/avales
        if ($request->hasFile('archivo')) {
            $archivo = $request->file('archivo');
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName(); // Para evitar duplicados
            $archivo->move(public_path('uploads/avales'), $nombreArchivo);

            // Guardar la ruta relativa para usarla directamente en asset()
            $avale->archivo = 'uploads/avales/' . $nombreArchivo;
        }

        $avale->save();

        return redirect()->route('admin.proyectos.avales.index', $proyecto->id)
            ->with('success', 'Aval actualizado correctamente.');
    }

// public function update(Request $request, Proyecto $proyecto, Aval $avale)
// {
//     $request->validate([
//         'estado_id' => 'required|exists:estado_avales,id',
//         'observaciones' => 'nullable|string',
//         'archivo' => 'nullable|file|mimes:pdf,docx,excel,jpg,png,jpeg|max:2048',
//     ]);

//     $avale->estado_id = $request->estado_id;
//     $avale->observaciones = $request->observaciones;

//     // Procesar y guardar el archivo en public/uploads/avales
//     if ($request->hasFile('archivo')) {
//         $archivo = $request->file('archivo');
//         $nombreArchivo = time() . '_' . $archivo->getClientOriginalName(); // Para evitar duplicados
//         $archivo->move(public_path('uploads/avales'), $nombreArchivo);

//         // Guardar la ruta relativa para usarla directamente en asset()
//         $avale->archivo = 'uploads/avales/' . $nombreArchivo;
//     }

//     $avale->save();

//     return redirect()->route('admin.proyectos.avales.index', $proyecto->id)
//         ->with('success', 'Aval actualizado correctamente.');
// }


// public function update(Request $request, Proyecto $proyecto, Aval $avale)
// {
//     $request->validate([
//         'estado_id' => 'required|exists:estado_avales,id',
//         'observaciones' => 'nullable|string',
//         'archivo' => 'nullable|file|mimes:pdf,jpg,png',
//     ]);

//     $avale->estado_id = $request->estado_id;
//     $avale->observaciones = $request->observaciones;

//     if ($request->hasFile('archivo')) {
//         $archivo = $request->file('archivo')->store('uploads/avales', 'public');
//         $avale->archivo = $archivo;
//     }

//     $avale->save();

//     return redirect()->route('admin.proyectos.avales.index', $proyecto->id)
//         ->with('success', 'Aval actualizado correctamente.');
// }

}
