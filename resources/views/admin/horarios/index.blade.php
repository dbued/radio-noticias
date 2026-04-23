@extends('layouts.main')

@section('title', 'Horario de Programación - Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="bi bi-calendar-week me-2 text-primary"></i>Horario de Programación
            </h1>
            <p class="text-muted mb-0">Administra los programas de tu radio</p>
        </div>
        <a href="{{ route('admin.horarios.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Nuevo Programa
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-ul me-2"></i>Todos los Programas
                        <span class="badge bg-secondary ms-2">{{ $horarios->count() }}</span>
                    </h5>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($horarios->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-week display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No hay programas</h4>
                    <p class="text-muted">Crea tu primer programa para comenzar</p>
                    <a href="{{ route('admin.horarios.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Crear Programa
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Día</th>
                                <th>Hora Inicio</th>
                                <th>Hora Fin</th>
                                <th>Programa</th>
                                <th>Presentador</th>
                                <th>Estado</th>
                                <th class="text-end px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($horarios as $horario)
                                <tr>
                                    <td class="px-4">
                                        <span class="badge bg-primary">
                                            {{ $dias[$horario->dia_semana] }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-clock me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }}
                                    </td>
                                    <td>
                                        <i class="bi bi-clock me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $horario->programa }}</div>
                                        @if($horario->descripcion)
                                            <small class="text-muted">{{ Str::limit($horario->descripcion, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($horario->presentador)
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-person me-1"></i>
                                                {{ $horario->presentador }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.horarios.toggle', $horario->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm {{ $horario->activo ? 'btn-success' : 'btn-secondary' }}"
                                                    title="{{ $horario->activo ? 'Click para desactivar' : 'Click para activar' }}">
                                                <i class="bi {{ $horario->activo ? 'bi-check-circle' : 'bi-circle' }} me-1"></i>
                                                {{ $horario->activo ? 'Activo' : 'Inactivo' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.horarios.edit', $horario->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.horarios.destroy', $horario->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar este programa?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <a href="/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al inicio
        </a>
        <a href="{{ route('admin.noticias.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-newspaper me-2"></i>Noticias
        </a>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-broadcast me-2"></i>Radio
        </a>
    </div>
</div>
@endsection