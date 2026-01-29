<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsuarioRolController extends Controller
{
    public function edit(User $usuario)
    {
        $roles = Role::all(); // Todos los roles disponibles
        return view('admin.usuarios.asignarol', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,name',
        ]);

        // Asignar roles (reemplaza todos los existentes)
        $usuario->syncRoles($request->roles ?? []);

        return redirect()->route('admin.usuarios.index')->with('exito', 'Roles actualizados correctamente.');
    }
}