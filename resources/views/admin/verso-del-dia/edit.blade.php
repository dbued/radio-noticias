@extends('layouts.main')

@section('title', 'Nuevo Verso - Admin')

@section('content')
<div class="container py-5">
    <h1 class="h2 fw-bold mb-4">
        <i class="bi bi-book-plus me-2 text-primary"></i>Nuevo Verso
    </h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.verso-del-dia.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="libro" class="form-label">Libro <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="libro" name="libro" value="{{ old('libro') }}" placeholder="Ej: Juan" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="capitulo" class="form-label">Capítulo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="capitulo" name="capitulo" value="{{ old('capitulo') }}" placeholder="Ej: 3" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="versiculo" class="form-label">Versículo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="versiculo" name="versiculo" value="{{ old('versiculo') }}" placeholder="Ej: 16" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="contenido" class="form-label">Contenido <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="contenido" name="contenido" rows="4" placeholder="Versículo bíblico" required>{{ old('contenido') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="reflexion" class="form-label">Reflexión</label>
                    <textarea class="form-control" id="reflexion" name="reflexion" rows="4" placeholder="Reflexión o aplicación del verso">{{ old('reflexion') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" {{ old('activo') ? 'checked' : 'checked' }}>
                            <label class="form-check-label" for="activo">
                                Verso activo
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Guardar Verso
                    </button>
                    <a href="{{ route('admin.verso-del-dia.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection