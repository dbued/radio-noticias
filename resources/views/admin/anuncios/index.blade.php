@extends('layouts.main')

@section('title', 'Gestión de Anuncios - Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="bi bi-megaphone me-2 text-primary"></i>Gestión de Anuncios
            </h1>
            <p class="text-muted mb-0">Administra los anuncios de tu sitio</p>
        </div>
        <a href="{{ route('admin.anuncios.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Nuevo Anuncio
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
                        <i class="bi bi-list-ul me-2"></i>Todos los Anuncios
                        <span class="badge bg-secondary ms-2">{{ $anuncios->count() }}</span>
                    </h5>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end mt-3 mt-md-0">
                        <span class="align-self-center text-muted small">
                            <span class="badge bg-success me-1">Activados</span>
                            <span class="badge bg-secondary">Desactivados</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($anuncios->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-megaphone display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No hay anuncios</h4>
                    <p class="text-muted">Crea tu primer anuncio para comenzar</p>
                    <a href="{{ route('admin.anuncios.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Crear Anuncio
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">ID</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Posición</th>
                                <th>Estilo</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th class="text-end px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($anuncios as $anuncio)
                                <tr>
                                    <td class="px-4 text-muted">#{{ $anuncio->id }}</td>
                                    <td>
                                        <div class="fw-medium">{{ Str::limit($anuncio->titulo, 40) }}</div>
                                        @if($anuncio->imagen)
                                            <small class="text-success">
                                                <i class="bi bi-image me-1"></i>Con imagen
                                            </small>
                                        @else
                                            <small class="text-muted">
                                                <i class="bi bi-card-text me-1"></i>
                                                @if($anuncio->contenido)
                                                    Con texto
                                                @else
                                                    Sin contenido
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $anuncio->tipo === 'banner' ? 'info' : 'warning' }} text-dark">
                                            <i class="bi {{ $anuncio->tipo === 'banner' ? 'bi-image' : 'bi-type' }} me-1"></i>
                                            {{ ucfirst($anuncio->tipo) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            @switch($anuncio->posicion)
                                                @case('header')
                                                    <i class="bi bi-uppercase me-1"></i>Header
                                                    @break
                                                @case('sidebar')
                                                    <i class="bi bi-layout-sidebar me-1"></i>Sidebar
                                                    @break
                                                @case('entre_noticias')
                                                    <i class="bi bi-list-columns me-1"></i>EntreNoticias
                                                    @break
                                                @case('footer')
                                                    <i class="bi bi-downcase me-1"></i>Footer
                                                    @break
                                            @endswitch
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $anuncio->color_fondo ?: '#6c757d' }}; color: {{ $anuncio->color_texto ?: '#ffffff' }}">
                                            {{ ucfirst($anuncio->estilo ?: 'normal') }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.anuncios.toggle', $anuncio->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm {{ $anuncio->activo ? 'btn-success' : 'btn-secondary' }}"
                                                    title="{{ $anuncio->activo ? 'Click para desactivar' : 'Click para activar' }}">
                                                <i class="bi {{ $anuncio->activo ? 'bi-check-circle' : 'bi-circle' }} me-1"></i>
                                                {{ $anuncio->activo ? 'Activo' : 'Inactivo' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $anuncio->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.anuncios.edit', $anuncio->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.anuncios.destroy', $anuncio->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar este anuncio?')">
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
    </div>
</div>
@endsection