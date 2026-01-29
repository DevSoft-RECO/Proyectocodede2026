@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Avales Asignados al Proyecto</h4>

                {{-- Mensajes de éxito/error --}}
                @include('_message')

                <p class="card-description">
                    <code>Proyecto: {{ $proyecto->titulo }} | Expediente: {{ $proyecto->numero_expediente }}</code>
                </p>

                {{-- Botón para Asignar Avales --}}
                @can('Dar Seguimiento Aval')
                <a href="{{ route('admin.proyectos.avales.create', $proyecto->id) }}" class="btn btn-success create-new-button d-inline-block px-4 mb-3">
                    + Asignar Avales al Proyecto
                </a>
                @endcan

                @if($proyecto->avales->count() > 0)
                    <div class="table-responsive">
                        @php
                            $tipos = [1 => 'EDUCACIÓN', 2 => 'SALUD', 3 => 'CIV', 4 => 'MARN', 5 => 'CONRED'];
                            $permisosAvales = [
                                1 => 'aval-educacion',
                                2 => 'aval-salud',
                                3 => 'aval-civ',
                                4 => 'aval-marn',
                                5 => 'aval-conred',
                            ];
                        @endphp
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th> Tipo de Aval </th>
                                    <th> Estado </th>
                                    <th> Observaciones </th>
                                    <th class="text-center"> Opciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proyecto->avales as $aval)
                                    <tr>
                                        <td>{{ $tipos[$aval->tipo_aval] ?? 'Desconocido' }}</td>
                                        <td>{{ $aval->estadoAval->nombre ?? 'Sin estado' }}</td>
                                       <td>{{ $aval->observaciones ? Str::limit($aval->observaciones, 50) : 'N/A' }}</td>
                                        <td class="text-center">
                                            @can($permisosAvales[$aval->tipo_aval] ?? '')
                                                <a href="{{ route('admin.proyectos.avales.edit', [$proyecto->id, $aval->id]) }}" class="btn btn-warning btn-sm" title="Editar Aval">
                                                    <img src="{{ asset('assets/images/icons/edit.png') }}" alt="Editar" width="24" height="24">
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info mt-3" role="alert">
                        No hay avales asignados a este proyecto.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
