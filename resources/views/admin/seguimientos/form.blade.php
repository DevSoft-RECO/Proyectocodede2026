@extends('admin.layouts.app')

@section('content')
{{-- Mantenemos las clases de tu template original --}}
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            
            {{-- Encabezado limpio con icono --}}
            <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                <div class="bg-primary bg-opacity-10 p-2 rounded me-3 text-primary">
                    <i class="fas fa-search fa-lg"></i>
                </div>
                <div>
                    <h4 class="card-title mb-1">Consulta de Seguimiento</h4>
                    <p class="text-muted small mb-0">Ingrese el número de SNIP para ver el estado del proyecto.</p>
                </div>
            </div>

            @include('_message')

            <form action="{{ route('admin.seguimiento.buscar') }}" method="POST">
                @csrf
                <div class="row align-items-end">
                    {{-- Columna del Input (más ancha para dar espacio al número) --}}
                    <div class="col-md-8 mb-3 mb-md-0">
                        <label for="numero_expediente" class="form-label fw-bold text-muted small text-uppercase">
                            Número de SNIP
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="fas fa-hashtag"></i>
                            </span>
                            <input type="text" 
                                   name="numero_expediente" 
                                   id="numero_expediente" 
                                   class="form-control bg-light border-start-0" 
                                   placeholder="Ej: 294850" 
                                   required>
                        </div>
                    </div>
                    
                    {{-- Columna del Botón --}}
                    <div class="col-md-4">
                        <button class="btn btn-primary btn-lg w-100 shadow-sm" type="submit">
                            <i class="fas fa-search me-2"></i> Buscar Proyecto
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection