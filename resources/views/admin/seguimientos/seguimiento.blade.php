@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">Seguimiento del Proyecto: {{ Str::limit($proyecto->titulo, 25) }}</h4>
                <div>
                    <a href="{{ route('admin.proyectos.show', $proyecto->id) }}" class="btn btn-primary me-2">← Volver a detalles</a>
                </div>
            </div>

            <p><strong>Expediente SNIP:</strong> {{ $proyecto->numero_expediente }}</p>
            <p><strong>Título:</strong> {{ $proyecto->titulo }}</p>
            <p><strong>Fondos:</strong> {{ $proyecto->fondo?->nombre ?? 'Sin fondo asignado' }}</p>

            @include('_message')

            {{-- Botón para inicializar seguimiento si no existen etapas --}}
            @if($etapas->isEmpty())
                @can('Iniciar Proyectos')
                    <form action="{{ route('admin.seguimiento.inicializar', $proyecto->id) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            Inicializar Seguimiento (Crear etapas)
                        </button>
                    </form>
                @endcan
            @endif

            <p class="card-description"><code>Listado de etapas del proyecto</code></p>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Etapa</th>
                            <th>Estado</th>
                            <th>Area Actual</th>
                            <th>Modificado por</th>
                            <th>Fecha de modificación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $mostrar = true;
                        @endphp

                        @forelse ($etapas as $etapa)
                            @if($mostrar)
                                <tr>
                                    <td>{{ $etapa->catalogoEtapa->orden}}</td>
                                    <td>{{ $etapa->catalogoEtapa->nombre ?? 'Etapa desconocida' }}</td>
                                    <td>
                                        @if($etapa->estado)
                                            <span class="badge bg-{{ $etapa->estado->nombre == 'Corregir' ? 'warning' : ($etapa->estado->nombre == 'Faltan Documentos' ? 'info' : 'success') }}">
                                                {{ $etapa->estado->nombre }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">Sin definir</span>
                                        @endif
                                    </td>
                                    <td>{{ $etapa->observacion }}</td>
                                    <td>{{ $etapa->usuario?->name ?? 'Sin registro' }}</td>
                                    <td>{{ $etapa->fecha_modificacion ? \Carbon\Carbon::parse($etapa->fecha_modificacion)->format('d/m/Y h:i A') : 'Sin fecha' }}</td>
                                    <td>
                                        @php
                                            $permisoEtapa = 'editar etapa ' . ($etapa->catalogoEtapa->orden ?? $etapa->id);
                                        @endphp

                                        @if($etapa->estado_id != 3 || ($etapa->catalogoEtapa->orden >= 14))
                                            @can($permisoEtapa)
                                                <a href="{{ route('admin.seguimiento.edit', $etapa->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                            @endcan
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>✔ Completado</button>
                                        @endif

                                    </td>

                                </tr>

                                @php
                                    // Solo mostrar la siguiente etapa si la actual está aprobada
                                    $mostrar = $etapa->estado_id == 3;
                                @endphp
                            @else
                                @break
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay etapas registradas para este proyecto.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
