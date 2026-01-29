@extends('admin.layouts.app')

@section('content')
<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-3">Asignar Rol a:</h4>
            <h3 class="fw-bold text-primary mb-4 ps-3 border-start border-4 border-primary">
                {{ strtoupper($usuario->name) }}
            </h3>
            <p class="card-description">Seleccione los roles que desea asignar</p>

            <form action="{{ route('admin.usuarios.roles.update', $usuario->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    @foreach($roles as $rol)
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $rol->name }}"
                                id="switch-{{ $rol->id }}" {{ $usuario->hasRole($rol->name) ? 'checked' : '' }}>
                            <label class="form-check-label" for="switch-{{ $rol->id }}">
                                {{ ucfirst($rol->name) }}
                            </label>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary me-2">Guardar</button>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
