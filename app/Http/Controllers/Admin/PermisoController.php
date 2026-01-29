<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;


class PermisoController extends Controller
{

    
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
      
        $permisos = Permission::paginate(10); 
        return view('admin.permisos.lista', compact('permisos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.permisos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => 'web',
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('admin.permisos.index')->with('success', 'Permiso creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permiso = Permission::findOrFail($id);
        return view('admin.permisos.edit', compact('permiso'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
        ]);

        $permiso = Permission::findOrFail($id);
        $permiso->name = $request->name;
        $permiso->guard_name = 'web';
        $permiso->descripcion = $request->descripcion;
        $permiso->save();

        return redirect()->route('admin.permisos.index')->with('success', 'Permiso actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permiso = Permission::findOrFail($id);
        $permiso->delete();

        return redirect()->route('admin.permisos.index')->with('success', 'Permiso eliminado correctamente.');
    }
    
}
