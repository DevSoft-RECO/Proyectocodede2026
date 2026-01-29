@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            @include('_message')
            @can('Crear Proyectos')
            <a class="btn btn-success create-new-button d-inline-block px-4 mb-3" href="{{ route('admin.proyectos.create') }}">
                + Crear Nuevo Proyecto
            </a>
            @endcan


            {{-- <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" id="buscador" placeholder="Buscar por expediente o título...">
                </div>
                <div class="col-md-4">
                    <select id="filtro-anio" class="form-control">
                        <option value="">-- Todos los años --</option>
                        @foreach ($anios as $anio)
                            <option value="{{ $anio }}">{{ $anio }}</option>
                        @endforeach
                    </select>
                </div>
            </div> --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" id="buscador" placeholder="Buscar por expediente o título...">
                </div>
                <div class="col-md-4 ">
                    <select id="filtro-anio" class="form-control ">
                        <option value="">-- Todos los años --</option>
                        @foreach ($anios as $anio)
                            <option value="{{ $anio }}" {{ $anio == now()->year ? 'selected' : '' }}>
                                {{ $anio }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            

            <h4 class="card-title">Expedientes de Proyectos {{ isset($tipo) ? '- ' . $tipo : '' }}</h4>
            <p class="card-description"><code>Listado de proyectos ingresados</code></p>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th> # SNIP </th>
                            <th> Título </th>
                            <th> Municipio </th>
                            <th> Fondo </th>
                            <th> Año </th>
                            <th class="text-center"> Opciones </th>
                        </tr>
                    </thead>
                    <tbody id="tabla-proyectos">
                        @foreach ($proyectos as $proyecto)
                            <tr>
                                <td>{{ $proyecto->numero_expediente }}</td>
                                {{-- <td>{{ $proyecto->titulo }}</td> --}}
                                <td>{{ Str::limit($proyecto->titulo, 15) }}</td>
                                <td>{{ $proyecto->municipio->nombre ?? 'No definido' }}</td>
                                <td>{{ $proyecto->fondo->nombre ?? 'No definido' }}</td>
                                <td>{{ $proyecto->anio }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.proyectos.show', $proyecto->id) }}" class="btn btn-info btn-sm">Ver</a>
                                    @can('Editar Proyectos')
                                    <a href="{{ route('admin.proyectos.edit', $proyecto->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                    @endcan
                                    @can('Eliminar Proyectos')
                                    <form action="{{ route('admin.proyectos.destroy', $proyecto->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este proyecto?')">
                                            Eliminar
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                </table>
            </div>

            {{-- Paginación --}}
            <div class="mt-3 d-flex justify-content-center">
                {{ $proyectos->appends(request()->all())->links('pagination::bootstrap-5') }}
            </div>


        </div>
    </div>
</div>

<!-- Modal para eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEliminar" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar este proyecto, no podras deshacer los cambios?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
            </div>
        </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('buscador');
    const selectAnio = document.getElementById('filtro-anio');
    const tablaBody = document.querySelector('#tabla-proyectos');

    // Configura axios con CSRF token
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function buscar() {
        const search = input.value.trim();
        const anio = selectAnio.value;

        axios.get(`{{ route('admin.proyectos.buscar') }}`, {
            params: { search: search, anio: anio }
        })
        .then(response => {
            const data = response.data;
            tablaBody.innerHTML = '';

            if (data.length > 0) {
                data.forEach(proyecto => {
                    tablaBody.innerHTML += `
                        <tr>
                            <td>${proyecto.numero_expediente}</td>
                            <td>${proyecto.titulo}</td>
                            <td>${proyecto.municipio}</td>
                            <td>${proyecto.fondo}</td>
                            <td>${proyecto.anio}</td>
                            <td class="text-center">
                                <a href="/admin/proyectos/${proyecto.id}" class="btn btn-info btn-sm">Ver</a>
                                <a href="/admin/proyectos/${proyecto.id}/edit" class="btn btn-warning btn-sm">Editar</a>
                                <!-- Eliminación desactivada por seguridad en resultados dinámicos -->
                                <!--
                                <button class="btn btn-danger btn-sm" disabled>Eliminar</button>
                                -->
                                 <button class="btn btn-danger btn-sm btn-eliminar" data-id="${proyecto.id}" data-bs-toggle="modal" data-bs-target="#modalEliminar">Eliminar</button>
    </td>
                            </td>
                        </tr>
                    `;
                });
                
            } else {
                tablaBody.innerHTML = '<tr><td colspan="6" class="text-center">No se encontraron resultados.</td></tr>';
            }

            
        })
        .catch(error => {
            console.error('Error al buscar proyectos:', error);
        });
    }
        // Agrega el evento UNA sola vez
    tablaBody.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-eliminar')) {
            const id = e.target.getAttribute('data-id');
            const form = document.getElementById('formEliminar');
            form.setAttribute('action', `/admin/proyectos/${id}`);
        }
    });

    input.addEventListener('keyup', buscar);
    selectAnio.addEventListener('change', buscar);

});
</script>
@endpush
