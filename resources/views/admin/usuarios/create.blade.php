@extends('admin.layouts.app')

@section('content')

<div class="col-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Nuevo Usuario</h4>
            <p class="card-description">Complete el formulario para agregar un nuevo usuario</p>

            <form class="forms-sample" action="{{ route('admin.usuarios.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Nombre --}}
                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                        id="name" name="name" value="{{ old('name') }}" placeholder="Nombre completo" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        id="password" name="password" placeholder="********" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Confirmar Contraseña --}}
                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contraseña</label>
                    <input type="password" class="form-control"
                        id="password_confirmation" name="password_confirmation" placeholder="********" required>
                </div>

                {{-- Foto --}}
                <div class="form-group">
                    <label for="photo">Fotografía</label>
                    <input type="file" class="form-control-file @error('photo') is-invalid @enderror"
                        id="photo" name="photo" accept="image/*">
                    @error('photo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Botones --}}
                <button type="submit" class="btn btn-primary mr-2">Guardar</button>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-dark">Cancelar</a>

            </form>
        </div>
    </div>
</div>

@endsection
