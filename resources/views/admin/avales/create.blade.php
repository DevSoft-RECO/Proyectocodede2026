@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-8 offset-lg-2 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center mb-4">Asignar Avales al Proyecto</h4>

                {{-- Mensajes de éxito/error --}}
                @include('_message')

                <p class="card-description text-center">
                    <code>Proyecto: {{ $proyecto->titulo }} | Expediente: {{ $proyecto->numero_expediente }}</code>
                </p>
                <form action="{{ route('admin.proyectos.avales.asignar', $proyecto->id) }}" method="POST">
                    @csrf

                    <h5 class="mb-3">Seleccione los Avales que desea asignar:</h5>

                    <div class="row">
                        {{-- @foreach($tiposAval as $tipo)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        name="tipo_aval[]" 
                                        value="{{ $tipo->id }}" 
                                        id="tipo_aval_{{ $tipo->id }}"
                                        @if($proyecto->avales->pluck('tipo_aval')->contains($tipo->id)) checked @endif
                                    >
                                    <label class="form-check-label" for="tipo_aval_{{ $tipo->id }}">
                                        {{ $tipo->nombre }}
                                    </label>
                                </div>
                            </div>
                        @endforeach --}}
                        @foreach($tiposAval as $tipo)
                        @php
                            $permisosAvales = [
                                1 => 'aval-educacion',
                                2 => 'aval-salud',
                                3 => 'aval-civ',
                                4 => 'aval-marn',
                                5 => 'aval-conred',
                            ];
                            $permiso = $permisosAvales[$tipo->id] ?? null;
                        @endphp

                        @can($permiso)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        name="tipo_aval[]" 
                                        value="{{ $tipo->id }}" 
                                        id="tipo_aval_{{ $tipo->id }}"
                                        @if($proyecto->avales->pluck('tipo_aval')->contains($tipo->id)) checked @endif
                                    >
                                    <label class="form-check-label" for="tipo_aval_{{ $tipo->id }}">
                                        {{ $tipo->nombre }}
                                    </label>
                                </div>
                            </div>
                        @endcan
                    @endforeach

                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            {{ $proyecto->avales->count() > 0 ? 'Actualizar Avales' : 'Asignar Avales' }}
                        </button>
                                        <a href="{{ route('admin.proyectos.avales.index', $proyecto->id) }}" class="btn btn-secondary px-4">
                                            Cancelar
                                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function () {
    // Guardamos los checkboxes y su estado inicial
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="tipo_aval[]"]');
    const estadosIniciales = {};

    checkboxes.forEach(cb => {
        estadosIniciales[cb.id] = cb.checked;
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            // Si el checkbox estaba marcado y ahora se desmarca
            if (estadosIniciales[this.id] && !this.checked) {
                const confirmacion = confirm('Al desmarcar este aval se eliminarán todos los datos relacionados. ¿Desea continuar? si esta seguro presione aceptar y luego actualizar aval');
                if (!confirmacion) {
                    // Si el usuario cancela, volver a marcar el checkbox
                    this.checked = true;
                } else {
                    // Actualizar el estado inicial para evitar que vuelva a pedir confirmación si cambia otra vez
                    estadosIniciales[this.id] = false;
                }
            } else {
                // Si se marcó (o no estaba marcado antes), actualizamos el estado
                estadosIniciales[this.id] = this.checked;
            }
        });
    });
});
</script>
