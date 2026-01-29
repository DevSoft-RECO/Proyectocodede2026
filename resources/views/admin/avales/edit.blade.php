@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-8 mx-auto grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Editar Proceso de Aval del Proyecto: {{ $proyecto->nombre }}</h4>

                {{-- Mensajes de error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>¡Atención!</strong> Corrige los siguientes errores:
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Formulario de edición --}}
                <form action="{{ route('admin.proyectos.avales.update', ['proyecto' => $proyecto->id, 'avale' => $aval->id]) }}" 
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Tipo de Aval (solo lectura) --}}
                    <div class="form-group mb-3">
                        <label for="tipo_aval"><strong>Tipo de Aval:</strong></label>
                        <input type="text" class="form-control bg-light" 
                               value="{{ $aval->tipoAval->nombre }}" readonly>
                    </div>

                    {{-- Estado --}}
                    <div class="form-group mb-3">
                        <label for="estado_id"><strong>Estado del Aval:</strong></label>
                        <select name="estado_id" id="estado_id" class="form-control" required>
                            <option value="">-- Seleccione un Estado --</option>
                            @foreach ($estadoAvales as $estado)
                                <option value="{{ $estado->id }}" 
                                    {{ $aval->estado_id == $estado->id ? 'selected' : '' }}>
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Observaciones --}}
                    <div class="form-group mb-3">
                        <label for="observaciones"><strong>Observaciones:</strong></label>
                        <textarea name="observaciones" id="observaciones" 
                                  class="form-control" rows="3">{{ old('observaciones', $aval->observaciones) }}</textarea>
                    </div>

                    {{-- Archivo (opcional) --}}
                    <div class="form-group mb-3">
                        <label for="archivo"><strong>Archivo (opcional):</strong></label>
                        <input type="file" name="archivo" id="archivo" class="form-control">
                        @if ($aval->archivo)
                            <p class="mt-2">
                                Archivo actual: 
                                <a href="{{ asset('storage/' . $aval->archivo) }}" target="_blank" class="text-primary">
                                    Ver archivo
                                </a>
                            </p>
                        @endif
                    </div>

                    {{-- Botones --}}
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success px-4">Actualizar Aval</button>
                        <a href="{{ route('admin.proyectos.avales.index', $proyecto->id) }}" 
                           class="btn btn-secondary px-4">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
