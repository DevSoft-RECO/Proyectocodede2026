@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Permisos del Sistema</h4>
                @include('_message')

                <a class="btn btn-success create-new-button d-inline-block px-4 mb-3" href="{{ route('admin.permisos.create') }}">
                    + Crear Nuevo Permiso
                </a>

                <p class="card-description"><code>Lista de permisos agregados</code></p>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th> Nombre </th>
                                <th> Descripción </th>
                                <th> Fecha de Creación </th>
                                <th> Fecha de Actualización </th>
                                <th class="text-center"> Opciones </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permisos as $permiso)
                                <tr>
                                    <td>{{ $permiso->name }}</td>
                                    <td>{{ $permiso->descripcion }}</td>
                                    <td>{{ $permiso->created_at ? $permiso->created_at->format('d/m/Y h:i A') : 'No disponible' }}</td>
                                    <td>{{ $permiso->updated_at ? $permiso->updated_at->format('d/m/Y h:i A') : 'No disponible' }}</td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.permisos.edit', $permiso->id) }}" class="btn btn-warning btn-sm">Editar</a>

                                        <form action="{{ route('admin.permisos.destroy', $permiso->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este permiso?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center">
                    {{ $permisos->links('pagination::bootstrap-4') }}

                  
                </div>
            </div>
        </div>
    </div>
@endsection
