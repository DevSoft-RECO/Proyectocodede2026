@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Centro de Usuario</h4>
                    @role('admin')
                    <a class="btn btn-success btn-sm d-flex align-items-center gap-2" href="{{ route('admin.usuarios.create') }}">
                        <i class="icon-plus"></i> + Crear Nuevo Usuario
                    </a>
                    @endrole
                </div>

                @include('_message')

                <p class="card-description text-muted">
                    Lista de usuarios registrados y sus roles asignados.
                </p>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 60px;"> Foto </th>
                                <th> Nombre </th>
                                <th> Correo Electrónico </th>
                                <th> Actualizado </th>
                                <th class="text-center"> Opciones </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr class="align-middle"> {{-- CORRECCIÓN DE IMAGEN --}}
                                    <td>
                                        @if($usuario->photo)
                                            <img src="{{ asset($usuario->photo) }}" 
                                                 alt="foto" 
                                                 class="rounded-circle border"
                                                 style="width: 40px; height: 40px; min-width: 40px; object-fit: cover;">
                                        @else
                                            {{-- Imagen por defecto si no tiene foto --}}
                                            <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center text-white" 
                                                 style="width: 40px; height: 40px; font-weight: bold;">
                                                {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="fw-bold">{{ $usuario->name }}</td>
                                    <td>{{ $usuario->email }}</td>

                                    <td class="text-muted small">
                                        {{ $usuario->updated_at->format('d/m/Y') }}
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            
                                            {{-- Editar --}}
                                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-sm btn-outline-primary p-1" title="Editar Usuario">
                                                <img src="{{ asset('assets/images/icons/edit.png') }}" alt="editar" width="20" height="20">
                                            </a>
                                            
                                            {{-- Asignar Rol --}}
                                            <a href="{{ route('admin.usuarios.roles.edit', $usuario->id) }}" class="btn btn-sm btn-outline-info p-1" title="Gestionar Roles">
                                                <img src="{{ asset('assets/images/icons/role.png') }}" alt="roles" width="20" height="20"> </a>
                                            
                                            {{-- Eliminar --}}
                                            <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger p-1"
                                                    onclick="return confirm('¿Estás seguro de eliminar a {{ $usuario->name }}? Esta acción no se puede deshacer.')"
                                                    title="Eliminar Usuario">
                                                    <img src="{{ asset('assets/images/icons/delete.png') }}" alt="Eliminar" width="20" height="20">
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection