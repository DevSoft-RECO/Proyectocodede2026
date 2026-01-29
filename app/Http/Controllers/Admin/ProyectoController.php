<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Municipio;
use App\Models\Fondo;
use App\Models\EtapaProyecto;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $proyectos = Proyecto::with('municipio', 'fondo')->latest()->paginate(15);
    
    //     // Agrupa por años únicos para el filtro
        
    //     $anios = Proyecto::select('anio')->distinct()->orderBy('anio', 'desc')->pluck('anio');
    
    //     return view('admin.proyectos.lista', compact('proyectos', 'anios'));
    // }

    public function index(Request $request)
{
    // Obtener el año seleccionado del filtro, o usar el año actual si no hay filtro
    $anioSeleccionado = $request->input('anio', now()->year);

    // Consultar proyectos filtrados por el año
    $proyectos = Proyecto::with('municipio', 'fondo')
        ->where('anio', $anioSeleccionado) 
        ->latest()
        ->paginate(15);

    // Obtener todos los años disponibles para el filtro
    $anios = Proyecto::select('anio')->distinct()->orderBy('anio', 'desc')->pluck('anio');

    return view('admin.proyectos.lista', compact('proyectos', 'anios', 'anioSeleccionado'));
}

    
    
    
 
    
    public function buscar(Request $request)
    {
        $query = Proyecto::query()->with('municipio', 'fondo');
    
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('numero_expediente', 'like', '%' . $request->search . '%')
                  ->orWhere('titulo', 'like', '%' . $request->search . '%');
            });
        }
    
        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }
    
        $proyectos = $query->limit(50)->get();
    
        $data = $proyectos->map(function ($p) {
            return [
                'id' => $p->id,
                'numero_expediente' => $p->numero_expediente,
                'titulo' => $p->titulo,
                'municipio' => $p->municipio->nombre ?? 'No definido',
                'fondo' => $p->fondo->nombre ?? 'No definido',
                'anio' => $p->anio,
                
            ];
        });
    
        return response()->json($data);
    }
    
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $municipios = Municipio::orderBy('nombre')->get();
        $fondos = Fondo::orderBy('nombre')->get();
        return view('admin.proyectos.create', compact('municipios', 'fondos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_expediente' => 'required|unique:proyectos',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'municipio_id' => 'required|exists:municipios,id',
            'fondo_id' => 'required|exists:fondos,id',
            'anio' => 'required|integer|min:2000|max:' . date('Y') + 1,
        ]);

        $proyecto = Proyecto::create($request->all());

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
     
  
            $proyecto = Proyecto::with(['municipio', 'fondo'])->findOrFail($id);
            return view('admin.proyectos.show', compact('proyecto'));

        
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        $municipios = Municipio::orderBy('nombre')->get();
        $fondos = Fondo::orderBy('nombre')->get();
        return view('admin.proyectos.edit', compact('proyecto', 'municipios', 'fondos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'municipio_id' => 'required|exists:municipios,id',
            'fondo_id' => 'required|exists:fondos,id',
            'anio' => 'required|integer|min:2000|max:' . date('Y') + 1,
        ]);

        $proyecto->update($request->all());

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();
        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto eliminado.');
    }


    

}
