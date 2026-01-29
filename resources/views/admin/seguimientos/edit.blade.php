@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            <h4>Editar:{{$etapa->catalogoEtapa->nombre }}</h4>
            
            <!-- Mostrar fecha de modificación (solo lectura) -->
            <div class="mb-3">
                <label for="fecha_modificacion" class="form-label">Fecha de Modificación</label>
                <input type="text" class="form-control" value="{{ $etapa->fecha_modificacion ? \Carbon\Carbon::parse($etapa->fecha_modificacion)->format('d/m/Y h:i A') : 'Sin fecha' }}" disabled>
                <!-- Campo oculto para enviar la fecha de modificación -->
                <input type="hidden" name="fecha_modificacion" value="{{ $etapa->fecha_modificacion }}">
            </div>

            <form action="{{ route('admin.seguimiento.update', $etapa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="estado_id">Estado de la Etapa</label>
                    <select name="estado_id" class="form-control" required>
                        <option value="">Seleccione un estado</option>
                        @foreach ($estadoEtapas as $estado)
                            <option value="{{ $estado->id }}" {{ $etapa->estado_id == $estado->id ? 'selected' : '' }}>
                                {{ $estado->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label for="observacion">Observación</label>
                    <textarea name="observacion" class="form-control" rows="4">{{ old('observacion', $etapa->observacion) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Actualizar Etapa</button>
                <a href="{{ route('admin.proyectos.seguimiento', $etapa->proyecto_id) }}" class="btn btn-secondary mt-3">Cancelar</a>
            </form>
            </div>
        </div>
    </div>
@endsection
