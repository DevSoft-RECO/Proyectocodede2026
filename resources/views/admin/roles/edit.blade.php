@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Editar Rol</h4>
        <form method="POST" action="{{ route('admin.roles.update', $rol->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre del Rol</label>
                <input type="text" name="name" class="form-control" value="{{ $rol->name }}">
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <input type="text" name="descripcion" class="form-control" value="{{ $rol->descripcion }}">
            </div>

            <hr>

            <div class="form-group">
                <label>Permisos:</label>
                <div class="row">
                    @foreach($permisos as $permiso)
                    <div class="col-md-3">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                name="permissions[]" 
                                value="{{ $permiso->name }}"  {{-- ANTES era $permiso->id --}}
                                class="form-check-input"
                                {{ $rol->hasPermissionTo($permiso->name) ? 'checked' : '' }}
                            >
                            <label class="form-check-label">{{ $permiso->name }}</label>
                        </div>
                    </div>
                @endforeach
                
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar Rol</button>
            
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>
@endsection
