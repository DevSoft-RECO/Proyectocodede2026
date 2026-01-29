@extends('admin.layouts.app')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Editar Perfil</h4>
            <p class="card-description">Actualiza la información del usuario</p>

            <form class="forms-sample" action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- CAMPO NOMBRE --}}
                <div class="form-group">
                    <label for="name">Nombre</label>
                    @role('Super Admin')
                        <input type="text" class="form-control" name="name" value="{{ old('name', $usuario->name) }}" required>
                    @else
                        {{-- Usuario normal: Solo lectura y deshabilitado --}}
                        <input type="text" class="form-control bg-light" value="{{ $usuario->name }}" readonly disabled>
                    @endrole
                </div>

                {{-- CAMPO EMAIL --}}
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    @role('Super Admin')
                        {{-- CORREGIDO: name="email" (antes tenías name="name") --}}
                        <input type="email" class="form-control" name="email" value="{{ old('email', $usuario->email) }}" required>
                    @else
                        <input type="email" class="form-control bg-light" value="{{ $usuario->email }}" readonly disabled>
                    @endrole
                </div>

                {{-- CAMPO PASSWORD (SOLO SUPER ADMIN) --}}
                @role('Super Admin')
                <div class="form-group border rounded p-3 bg-light mt-4 mb-4">
                    <label for="password" class="text-primary font-weight-bold">
                        <i class="icon-lock"></i> Cambiar Contraseña (Opcional)
                    </label>
                    <input type="password" 
                           class="form-control" 
                           name="password" 
                           id="password" 
                           autocomplete="new-password" 
                           placeholder="Escribe aquí solo si deseas cambiar la contraseña">
                    <small class="form-text text-muted">
                        Deja este campo en blanco para mantener la contraseña actual del usuario.
                    </small>
                </div>
                @endrole
                
                {{-- CAMPO FOTO (Accesible para todos) --}}
                <div class="form-group">
                    <label for="photo">Foto de Perfil</label><br>
                    @if ($usuario->photo)
                        <img src="{{ asset($usuario->photo) }}" alt="Foto actual" width="80" class="rounded mb-2" style="object-fit: cover; height: 80px;">
                    @endif                
                    <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                    
                    @error('photo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary mr-2">Actualizar Datos</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-dark">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection