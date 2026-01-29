@extends('admin.layouts.app')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Roles de Usuario</h4>
                @include('_message')
                <a class="btn btn-success create-new-button d-inline-block px-4 mb-3" href="{{ route('admin.roles.create') }}">
                    + Crear Nuevo Rol
                </a>

                <p class="card-description"><code>Lista de roles agregados</code></p>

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
                             @foreach ($roles as $rol)
                                <tr>
                                    <td>{{ $rol->name }}</td>
                                    <td>{{ $rol->descripcion }}</td>
                                    <td>{{ $rol->created_at ? $rol->created_at->format('d/m/Y h:i A') : 'No disponible' }}</td>
                                    <td>{{ $rol->updated_at ? $rol->updated_at->format('d/m/Y h:i A') : 'No disponible' }}</td>
                                    
                                    

                                    <td class="text-center">
                                        <a href="{{ route('admin.roles.edit', $rol->id) }}" class="btn btn-warning btn-sm">Editar</a>

                                        <form action="{{ route('admin.roles.destroy', $rol->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este rol?')">
                                                Eliminar
                                            </button>
                                        </form>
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
