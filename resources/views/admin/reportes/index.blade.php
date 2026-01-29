@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            <h4 class="card-title">Reporte de Proyectos</h4>
            @include('_message')

            <p class="card-description"><code>Filtra los proyectos registrados y genera el reporte</code></p>

            {{-- Formulario de filtros --}}
            <form method="GET" action="{{ route('admin.reportes.proyectos.exportar') }}">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Municipio:</label>
                        <select name="municipio_id" class="form-control">
                            <option value="">Todos</option>
                            @foreach($municipios as $municipio)
                                <option value="{{ $municipio->id }}">{{ $municipio->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fondo:</label>
                        <select name="fondo_id" class="form-control">
                            <option value="">Todos</option>
                            @foreach($fondos as $fondo)
                                <option value="{{ $fondo->id }}">{{ $fondo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Año:</label>
                        <select name="anio" class="form-control">
                            <option value="">Todos</option>
                            @foreach($anios as $anio)
                                <option value="{{ $anio }}">{{ $anio }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Exportar a Excel</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
