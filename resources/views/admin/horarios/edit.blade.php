@extends('layouts.main')

@section('title', 'Editar Programa - Admin')

@section('content')
<div class="container py-5">
    <h1 class="h2 fw-bold mb-4">
        <i class="bi bi-calendar-plus me-2 text-primary"></i>Editar Programa
    </h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.horarios.update', $horario->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="dia_semana" class="form-label">Día de la Semana <span class="text-danger">*</span></label>
                        <select class="form-select" id="dia_semana" name="dia_semana" required>
                            <option value="">Seleccionar día</option>
                            @foreach($dias as $key => $dia)
                                <option value="{{ $key }}" {{ old('dia_semana', $horario->dia_semana) == $key ? 'selected' : '' }}>{{ $dia }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="hora_inicio" class="form-label">Hora de Inicio <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $horario->hora_inicio) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="hora_fin" class="form-label">Hora de Fin <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $horario->hora_fin) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="programa" class="form-label">Nombre del Programa <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="programa" name="programa" value="{{ old('programa', $horario->programa) }}" placeholder="Ej: Noticias de la Mañana" required>
                </div>

                <div class="mb-3">
                    <label for="presentador" class="form-label">Presentador</label>
                    <input type="text" class="form-control" id="presentador" name="presentador" value="{{ old('presentador', $horario->presentador) }}" placeholder="Ej: Juan Pérez">
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Descripción breve del programa">{{ old('descripcion', $horario->descripcion) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="orden" class="form-label">Orden</label>
                    <input type="number" class="form-control" id="orden" name="orden" value="{{ old('orden', $horario->orden) }}" min="0">
                    <small class="text-muted">Orden de aparición dentro del mismo día</small>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $horario->activo) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">
                            Programa activo
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Actualizar Programa
                    </button>
                    <a href="{{ route('admin.horarios.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection