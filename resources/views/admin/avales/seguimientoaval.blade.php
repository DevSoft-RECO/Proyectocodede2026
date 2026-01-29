@extends('admin.layouts.app')

@section('content')
    <style>
        /* Encabezado principal del proyecto */
        .project-header {
            background: linear-gradient(135deg, #4b6cb7 0%, #3e66b6 100%);
            padding: 25px 20px;
            border-radius: 12px;
            text-align: center;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            position: relative;
        }

        .project-header h4 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }

        .project-header small {
            display: block;
            font-size: 0.95rem;
            margin-top: 8px;
            color: #d1d9e6;
        }

        .project-header::after {
            content: '';
            width: 80px;
            height: 4px;
            background: #fff;
            border-radius: 2px;
            display: block;
            margin: 15px auto 0;
        }

        /* Tarjeta de Aval */
        .aval-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .aval-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .aval-title {
            font-weight: bold;
            font-size: 1.1rem;
            color: #333;
        }

        .aval-state {
            display: inline-block;
            padding: 4px 10px;
            background: #0d6efd;
            color: #fff;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .aval-obs {
            color: #555;
            margin-top: 10px;
            font-size: 0.9rem;
            min-height: 40px;
        }

        .aval-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            font-size: 0.8rem;
            color: #777;
        }

        .aval-link {
            text-decoration: none;
            color: #0d6efd;
            font-weight: 500;
        }

        .aval-link:hover {
            text-decoration: underline;
        }
    </style>

    <div class="col-lg-10 mx-auto grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                {{-- Nuevo Encabezado Moderno --}}
                <div class="project-header">
                    <h4>Seguimiento de Avales del Proyecto</h4>
                    <small>{{ $proyecto->titulo }}</small>
                </div>

                @if($avales->isEmpty())
                    <div class="alert alert-info text-center mt-3">
                        Este proyecto no tiene avales asignados aún.
                    </div>
                @else
                    <div class="row">
                        @foreach($avales as $aval)
                            <div class="col-md-6 col-lg-4">
                                <div class="aval-card">
                                    <div>
                                        <div class="aval-title">{{ $aval->tipoAval->nombre }}</div>
                                        <div class="aval-state">{{ $aval->estadoAval->nombre }}</div>
                                        <div class="aval-obs">
                                            {{ Str::limit($aval->observaciones ?? 'Sin observaciones', 100) }}
                                        </div>
                                    </div>
                                    <div class="aval-footer">
                                        <span>{{ $aval->updated_at->format('d/m/Y H:i') }}</span>
                                        @if ($aval->archivo)
                                            <a href="{{ asset($aval->archivo) }}" target="_blank" class="aval-link">Ver archivo</a>
                                        @else
                                            <span class="text-muted">Sin archivo</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('admin.seguimiento.form') }}" class="btn btn-secondary">Buscar Nuevo Proyecto</a>
                </div>
            </div>
        </div>
    </div>
@endsection
