<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role; 

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.lista', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */

     public function create()
     {

         return view('admin.roles.create');
     }
     


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);
    
        $data = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web', // Siempre usar 'web'
            'descripcion' => $data['descripcion'], // Descripción separada
        ]);
    
        return redirect()->route('admin.roles.index')->with('success', 'Rol creado correctamente.');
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
    public function edit($id)
    {
        $rol = Role::findOrFail($id);
        $permisos = Permission::all(); // TODOS los permisos disponibles
        $permisosAsignados = $rol->permissions->pluck('id')->toArray(); // Permisos ya asignados
    
        return view('admin.roles.edit', compact('rol', 'permisos', 'permisosAsignados'));

    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
        ]);
    
        $rol = Role::findOrFail($id);
    
        $rol->name = $request->name;
        $rol->guard_name = 'web';
        $rol->descripcion = $request->descripcion;
        $rol->save();
    
        // Actualizar los permisos del rol
        $rol->syncPermissions($request->input('permissions', [])); // ← clave aquí
    
        return redirect()->route('admin.roles.index')->with('success', 'Rol actualizado correctamente.');
    }
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)  // ✅ Alternativa segura
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
