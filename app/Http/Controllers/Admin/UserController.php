<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\File;
// 1. IMPORTACIONES NUEVAS PARA LARAVEL 11/12
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

// 2. IMPLEMENTAR LA INTERFAZ HasMiddleware
class UserController extends Controller implements HasMiddleware
{
    /**
     * Definir los Middlewares para este controlador (Sustituye al __construct)
     */
    public static function middleware(): array
    {
        return [
            // Aplicamos el permiso 'Config Usuarios' a todo, MENOS a edit y update
            new Middleware('can:Config Usuarios', except: ['edit', 'update']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = User::all();
        return view('admin.usuarios.lista', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        $fotoPath = null;
        if ($request->hasFile('photo')) {
            $foto = $request->file('photo');
            $nombreFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/usuarios'), $nombreFoto);
            $fotoPath = 'uploads/usuarios/' . $nombreFoto;
        }
    
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'photo' => $fotoPath,
        ]);
    
        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente.');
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
        // PROTECCIÓN IDOR
        $userLogueado = Auth::user();

        if (!$userLogueado->hasRole('Super Admin') && $userLogueado->id != $id) {
            abort(403, 'No tienes permiso para editar este perfil.');
        }

        $usuario = User::findOrFail($id);
        return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $usuario)
    {
        // SEGURIDAD & LÓGICA DE ACTUALIZACIÓN
        $userLogueado = Auth::user();
        $esSuperAdmin = $userLogueado->hasRole('Super Admin');

        // Protección IDOR
        if (!$esSuperAdmin && $userLogueado->id != $usuario->id) {
            abort(403, 'No tienes permiso para actualizar este perfil.');
        }

        // --- Reglas Base ---
        $rules = [
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        // --- Reglas Admin ---
        if ($esSuperAdmin) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|unique:users,email,' . $usuario->id;
            
            if ($request->filled('password')) {
                $rules['password'] = 'string|min:6'; 
            }
        }

        $request->validate($rules, [
            'photo.max' => 'La imagen no debe superar los 2MB.',
        ]);

        // --- Procesar Foto ---
        if ($request->hasFile('photo')) {
            if ($usuario->photo && File::exists(public_path($usuario->photo))) {
                File::delete(public_path($usuario->photo));
            }
            $imagen = $request->file('photo');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/usuarios'), $nombreImagen);
            $usuario->photo = 'uploads/usuarios/' . $nombreImagen;
        }
        
        // --- Procesar Datos Admin ---
        if ($esSuperAdmin) {
            $usuario->name = $request->name;
            $usuario->email = $request->email;
            
            if ($request->filled('password')) {
                $usuario->password = Hash::make($request->password);
            }
        }

        $usuario->save(); 
    
        if ($esSuperAdmin) {
            return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario actualizado correctamente.');
        } else {
            return redirect()->back()->with('exito', 'Tu foto de perfil ha sido actualizada.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
    
        if ($usuario->photo && File::exists(public_path($usuario->photo))) {
            File::delete(public_path($usuario->photo));
        }
    
        $usuario->delete();
    
        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario eliminado correctamente.');
    }
}