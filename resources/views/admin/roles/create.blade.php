@extends('admin.layouts.app')

@section('content')

<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Nuevo Rol</h4>
            <p class="card-description">Complete el Formulario</p>

            
            <form class="forms-sample" action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Nombre del Rol</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nombre" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Descripción">
                </div>
                


                <button type="submit" class="btn btn-primary mr-2">Guardar</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-dark">Cancelar</a>
            </form>
        </div>
    </div>
</div>

@endsection
