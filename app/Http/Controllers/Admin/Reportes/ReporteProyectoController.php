<?php


namespace App\Http\Controllers\Admin\Reportes;;

use App\Http\Controllers\Controller;
use App\Models\Fondo;
use App\Models\Municipio;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Admin\Reportes\ProyectosExport;

class ReporteProyectoController extends Controller
{
    public function index()
    {
        $municipios = Municipio::all();
        $fondos = Fondo::all();
        $anios = range(now()->year, 2024); // años desde 2010 hasta actual

        return view('admin.reportes.index', compact('municipios', 'fondos', 'anios'));
    }

    public function exportar(Request $request)
    {
        $filtros = $request->only(['municipio_id', 'fondo_id', 'anio', 'etapa_id']);
        return Excel::download(new ProyectosExport($filtros), 'reporte_proyectos.xlsx');
    }
}

