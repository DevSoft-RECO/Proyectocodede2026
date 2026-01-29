@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="card-header-section mb-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <h4 class="card-title mb-3 mb-md-0">Detalle del Proyecto</h4>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <a href="{{ route('admin.proyectos.index') }}" class="btn btn-primary">
                            ← Volver al listado
                        </a>
                        @can('Ver Seguimiento')
                        <a href="{{ route('admin.seguimiento.ver.boton', $proyecto->numero_expediente) }}" class="btn btn-primary">
                            Ver Seguimiento
                        </a>
                        @endcan
                        @can('Dar Seguimiento')
                        <a href="{{ route('admin.proyectos.seguimiento', $proyecto->id) }}" class="btn btn-info">
                            Dar Seguimiento
                        </a>
                        @endcan
                         @can('Dar Seguimiento Aval')
                            <a href="{{ route('admin.proyectos.avales.index', $proyecto->id) }}" class="btn btn-info">
                                Gestionar Avales
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>Número de SNIP</th>
                    <td>{{ $proyecto->numero_expediente }}</td>
                </tr>
                <tr>
                    <th>Título</th>
                    <td>{{ $proyecto->titulo }}</td>
                </tr>
                <tr>
                    <th>Tipologia</th>
                    <td>{{ $proyecto->descripcion }}</td>
                </tr>
                <tr>
                    <th>Municipio</th>
                    <td>{{ $proyecto->municipio->nombre ?? 'No disponible' }}</td>
                </tr>
                <tr>
                    <th>Fondo</th>
                    <td>{{ $proyecto->fondo->nombre ?? 'No disponible' }}</td>
                </tr>
                <tr>
                    <th>Año</th>
                    <td>{{ $proyecto->anio }}</td>
                </tr>
                <tr>
                    <th>Creado</th>
                    <td>{{ $proyecto->created_at->format('d/m/Y h:i A') }}</td>
                </tr>
                <tr>
                    <th>Última Actualización</th>
                    <td>{{ $proyecto->updated_at->format('d/m/Y h:i A') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>
    table.table td,
    table.table th {
        white-space: normal !important;
        word-break: break-word;
        vertical-align: top;
    }
</style>
@endpush
