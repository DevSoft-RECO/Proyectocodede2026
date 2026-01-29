@extends('admin.layouts.app')

@section('content')
@push('styles')
    <link href="{{ asset('assets/css/perzonalizado/seguimiento.css') }}" rel="stylesheet">
@endpush

<div class="container-fluid py-4">
    {{-- ENCABEZADO CORPORATIVO FLOTANTE --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-header-custom border-0 shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">
                            <i class="fas fa-project-diagram text-primary me-2"></i>Seguimiento de Proyecto
                        </h4>
                        <div class="text-muted small">
                            <span class="badge bg-light text-dark border me-2">SNIP: {{ $proyecto->numero_expediente }}</span>
                            {{ Str::limit($proyecto->titulo, 80) }}
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3 mt-md-0 actions-wrapper">
                        @can('Dar Seguimiento')
                            <a href="{{ route('admin.proyectos.seguimiento', $proyecto->id) }}" class="btn btn-corporate-primary">
                                <i class="fas fa-tasks me-1"></i> Seguimiento
                            </a>
                        @endcan
                        @can('Dar Seguimiento Aval')
                            <a href="{{ route('admin.proyectos.avales.index', $proyecto->id) }}" class="btn btn-corporate-light">
                                <i class="fas fa-file-signature me-1"></i> Avales
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm card-main-container">
                <div class="card-body p-0">
                    
                    {{-- TABS ESTILIZADOS --}}
                    <div class="custom-tabs-container px-4 pt-3 border-bottom">
                        <ul class="nav nav-pills custom-pills" id="seguimientoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="proyecto-tab" data-bs-toggle="tab" data-bs-target="#proyecto" type="button">
                                    Seguimiento General
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="avales-tab" data-bs-toggle="tab" data-bs-target="#avales" type="button">
                                    Control de Avales
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content p-4" id="seguimientoTabsContent">
                        
                        {{-- TAB 1: TIMELINE PROYECTO --}}
                        <div class="tab-pane fade show active" id="proyecto" role="tabpanel">
                            
                            {{-- Barra de Progreso Superior --}}
                            @php
                                $porcentaje = $totalEtapas > 0 ? floor(($etapasAprobadas / $totalEtapas) * 100) : 0;
                                $colorBarra = $porcentaje < 40 ? 'bg-danger' : ($porcentaje < 70 ? 'bg-warning' : 'bg-success');
                            @endphp
                            
                            <div class="progress-corporate mb-5">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-uppercase fw-bold text-muted small tracking-wide">Progreso de ejecución</span>
                                    <span class="fw-bold text-dark">{{ $porcentaje }}%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar {{ $colorBarra }}" role="progressbar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                            </div>

                            @if($proyecto && $proyecto->etapas->count())
                                <div class="timeline-wrapper">
                                    @foreach ($etapasCatalogo as $index => $catEtapa)
                                        @php
                                            $etapa = $etapasProyecto[$catEtapa->id] ?? null;
                                            if(!$etapa || $etapa->estado_id == 4) continue;

                                            // Lógica de estado visual
                                            $statusClass = 'secondary';
                                            $iconStatus = 'fa-circle';
                                            
                                            if($etapa->estado->nombre == 'Aprobado') {
                                                $statusClass = 'success';
                                                $iconStatus = 'fa-check';
                                            } elseif($etapa->estado->nombre == 'Corregir') {
                                                $statusClass = 'warning';
                                                $iconStatus = 'fa-exclamation';
                                            }
                                        @endphp

                                        <div class="timeline-item">
                                            <div class="timeline-marker {{ $statusClass }}">
                                                <i class="fas {{ $iconStatus }}"></i>
                                            </div>
                                            
                                            <div class="timeline-content">
                                                <div class="card border-0 shadow-sm timeline-card hover-lift">
                                                    <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="step-badge me-3">{{ $catEtapa->orden }}</span>
                                                            <h6 class="mb-0 fw-bold text-dark">{{ $catEtapa->nombre }}</h6>
                                                        </div>
                                                        <span class="badge rounded-pill badge-status-{{ $statusClass }}">
                                                            {{ $etapa->estado->nombre }}
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="card-body pt-0">
                                                        <div class="row g-3">
                                                            <div class="col-md-8">
                                                                <label class="text-xs text-uppercase text-muted fw-bold mb-2">Observación Actual</label>
                                                                <div class="p-3 bg-light rounded-3 border-start border-4 border-{{ $statusClass }}">
                                                                    <p class="mb-0 text-sm text-dark">
                                                                        {{ $etapa->observacion ?? 'Sin observaciones registradas.' }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <ul class="list-unstyled small text-muted meta-list">
                                                                    <li><i class="fas fa-user-circle me-2"></i> {{ $etapa->usuario->name ?? 'N/A' }}</li>
                                                                    <li><i class="fas fa-briefcase me-2"></i> {{ $etapa->usuario?->getRoleNames()->first() ?? 'Staff' }}</li>
                                                                    <li><i class="far fa-clock me-2"></i> {{ $etapa->fecha_modificacion ? \Carbon\Carbon::parse($etapa->fecha_modificacion)->format('d/m/Y h:i A') : '--' }}</li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                        {{-- HISTORIAL ACORDEÓN (Diseño limpio) --}}
                                                        @if($etapa->historial->count())
                                                            <div class="mt-3">
                                                                <button class="btn btn-link btn-sm text-decoration-none p-0 text-muted" type="button" data-bs-toggle="collapse" data-bs-target="#hist-{{ $etapa->id }}">
                                                                    <i class="fas fa-history me-1"></i> Ver historial ({{ $etapa->historial->count() }})
                                                                </button>
                                                                <div class="collapse mt-2" id="hist-{{ $etapa->id }}">
                                                                    <div class="history-log p-3 rounded">
                                                                        @foreach($etapa->historial as $cambio)
                                                                            <div class="d-flex mb-3 history-entry">
                                                                                <div class="flex-shrink-0">
                                                                                    <div class="avatar-xs rounded-circle bg-soft-primary text-primary text-center">
                                                                                        <small>{{ substr($cambio->usuario->name ?? 'S', 0, 1) }}</small>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="flex-grow-1 ms-3">
                                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                                        <h6 class="mb-0 text-sm fw-bold">{{ $cambio->usuario->name ?? 'Sistema' }}</h6>
                                                                                        <small class="text-muted text-xs">{{ \Carbon\Carbon::parse($cambio->created_at)->diffForHumans() }}</small>
                                                                                    </div>
                                                                                    <p class="text-muted text-xs mb-1">{{ ucfirst(strtolower($cambio->accion)) }}</p>
                                                                                    
                                                                                    @php $detalles = $cambio->cambios ?? []; @endphp
                                                                                    @if(isset($detalles['estado']))
                                                                                        @php
                                                                                            $partes = explode('→', $detalles['estado']);
                                                                                            $n1 = $estadosNombres[trim($partes[0])] ?? trim($partes[0]);
                                                                                            $n2 = $estadosNombres[trim($partes[1] ?? '')] ?? trim($partes[1] ?? '');
                                                                                        @endphp
                                                                                        <div class="badge bg-white border text-dark text-xs mb-1">
                                                                                            {{ $n1 }} <i class="fas fa-arrow-right mx-1 text-muted"></i> {{ $n2 }}
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="empty-state-icon mb-3 text-muted">
                                        <i class="fas fa-folder-open fa-3x"></i>
                                    </div>
                                    <h5>Proyecto no iniciado</h5>
                                    <p class="text-muted">El cronograma de etapas aún no ha sido generado.</p>
                                </div>
                            @endif
                        </div>

                        {{-- TAB 2: AVALES (Mantenido pero estilizado) --}}
                        <div class="tab-pane fade" id="avales" role="tabpanel">
                            {{-- Aquí iría el contenido de avales, usando las mismas clases de 'card' y 'shadow-sm' para consistencia --}}
                            @if(isset($avales) && $avales->isEmpty())
                                <div class="alert alert-light text-center border-0 bg-soft-secondary">
                                    No hay avales registrados.
                                </div>
                            @else
                                <div class="row g-4 mt-2">
                                    @foreach($avales ?? [] as $aval)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card h-100 border-0 shadow-sm aval-card">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <span class="badge bg-soft-info text-info">{{ $aval->tipoAval->nombre }}</span>
                                                        <small class="text-muted">{{ $aval->updated_at->format('d/M Y') }}</small>
                                                    </div>
                                                    <h6 class="card-title text-truncate">{{ $aval->estadoAval->nombre }}</h6>
                                                    <p class="card-text text-muted small clamp-3">
                                                        {{ $aval->observaciones ?? 'Sin observaciones' }}
                                                    </p>
                                                    @if ($aval->archivo)
                                                        <a href="{{ asset($aval->archivo) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 mt-3">
                                                            <i class="fas fa-download me-1"></i> Ver Documento
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 mb-4">
                <a href="{{ route('admin.seguimiento.form') }}" class="btn btn-outline-secondary">
                    Nueva Búsqueda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection