@extends('admin.layouts.app')

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">

            <h4 class="card-title">Editar Proyecto</h4>
            @include('_message')

            <form action="{{ route('admin.proyectos.update', $proyecto->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="numero_expediente">Número de SNIP</label>
                    <input type="text" name="numero_expediente" class="form-control" value="{{ old('numero_expediente', $proyecto->numero_expediente) }}" required>
                </div>

                <div class="form-group">
                    <label for="titulo">Título del Proyecto</label>
                    <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $proyecto->titulo) }}" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Tipologia</label>
                    <textarea name="descripcion" class="form-control" rows="4" required>{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="municipio_id">Municipio</label>
                    <select name="municipio_id" class="form-control" required>
                        <option value="">-- Seleccione Municipio --</option>
                        @foreach ($municipios as $municipio)
                            <option value="{{ $municipio->id }}" {{ $proyecto->municipio_id == $municipio->id ? 'selected' : '' }}>
                                {{ $municipio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="fondo_id">Fondo</label>
                    <select name="fondo_id" class="form-control" required>
                        <option value="">-- Seleccione Fondo --</option>
                        @foreach ($fondos as $fondo)
                            <option value="{{ $fondo->id }}" {{ $proyecto->fondo_id == $fondo->id ? 'selected' : '' }}>
                                {{ $fondo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="anio">Año</label>
                    <input type="number" name="anio" class="form-control" value="{{ old('anio', $proyecto->anio) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Proyecto</button>
                <a href="{{ route('admin.proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
</div>
@endsection
