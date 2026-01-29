@extends('admin.layouts.app')

@section('content')

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Editar Permiso</h4>

            @include('_message') {{-- Muestra mensajes de éxito o error --}}

            <form action="{{ route('admin.permisos.update', $permiso->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- Método PUT para la actualización -->

                <div class="form-group">
                    <label for="name">Nuevo Nombre Permiso</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $permiso->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ old('descripcion', $permiso->descripcion) }}">
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('admin.permisos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>


@endsection
