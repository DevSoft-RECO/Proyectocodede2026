<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Aval;
use App\Models\CatalogoEtapa;
use App\Models\EstadoEtapa;

class SeguimientoPublicoController extends Controller
{
    /**
     * Muestra el formulario de búsqueda simple.
     */
    public function form()
    {
        return view('admin.seguimientos.form');
    }

    /**
     * Procesa la búsqueda desde el formulario POST.
     */
    public function buscar(Request $request)
    {
        $request->validate([
            'numero_expediente' => 'required',
        ]);

        $datos = $this->cargarDatosProyecto($request->numero_expediente);

        if (!$datos) {
            return redirect()->back()->with('error', 'El número de expediente no existe o no se encuentra registrado.');
        }

        // Desempaquetamos los datos para enviarlos a la vista
        return view('admin.seguimientos.resultado', $datos);
    }

    /**
     * Busca el proyecto desde un enlace GET (ej: botón en un correo o lista).
     */
    public function verDesdeBoton($numero_expediente)
    {
        $datos = $this->cargarDatosProyecto($numero_expediente);

        if (!$datos) {
            return redirect()->route('admin.seguimiento.form')->with('error', 'Expediente no encontrado.');
        }

        return view('admin.seguimientos.resultado', $datos);
    }

    /**
     * Lógica centralizada para cargar toda la data necesaria
     * optimizada para la Vista Corporativa.
     */
    private function cargarDatosProyecto($expediente)
    {
        // 1. Carga ansiosa (Eager Loading) profunda para evitar consultas lentas (N+1)
        $proyecto = Proyecto::with([
            'etapas.estado',            // Para ver el estado (Aprobado/Pendiente)
            'etapas.usuario',           // Quién modificó la etapa
            'etapas.historial' => function($q) {
                $q->latest();           // Ordenar historial por fecha
            },
            'etapas.historial.usuario', // Quién hizo el cambio en el historial
            'avales.tipoAval',          // Tipo de aval
            'avales.estadoAval'         // Estado del aval
        ])
        ->where('numero_expediente', $expediente)
        ->first();

        if (!$proyecto) {
            return null;
        }

        // 2. Obtener Catálogo Maestro (para dibujar la línea de tiempo correctamente)
        $etapasCatalogo = CatalogoEtapa::orderBy('orden')->get();

        // 3. Mapear etapas del proyecto por su ID de catálogo para acceso rápido
        $etapasProyecto = $proyecto->etapas->keyBy('catalogo_etapa_id');

        // 4. Cálculos para la barra de progreso
        $totalEtapas = $etapasCatalogo->count();
        // Asumiendo que el estado_id 3 es 'Aprobado' o 'Finalizado'
        $etapasAprobadas = $proyecto->etapas->where('estado_id', 3)->count(); 

        // 5. Diccionario de Estados para el historial (ej: "4 -> 3" se vea como "Pendiente -> Aprobado")
        $estadosNombres = EstadoEtapa::pluck('nombre', 'id')->toArray();

        // 6. Avales (ya cargados en la consulta principal, solo los extraemos)
        $avales = $proyecto->avales;

        // Retornamos un array con TODAS las variables que la vista nueva necesita
        return compact(
            'proyecto',
            'etapasCatalogo',
            'etapasProyecto',
            'avales',
            'totalEtapas',
            'etapasAprobadas',
            'estadosNombres'
        );
    }
}