@extends('layouts.main')

@section('title', 'Gestión de Noticias - Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="bi bi-newspaper me-2 text-primary"></i>Gestión de Noticias
            </h1>
            <p class="text-muted mb-0">Administra todas las noticias de tu sitio</p>
        </div>
        <a href="{{ route('admin.noticias.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Nueva Noticia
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
                        <i class="bi bi-list-ul me-2"></i>Todas las Noticias
                        <span class="badge bg-secondary ms-2">{{ $noticias->count() }}</span>
                    </h5>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end mt-3 mt-md-0">
                        <span class="align-self-center text-muted small">
                            <span class="badge bg-success me-1">Publicadas</span>
                            <span class="badge bg-secondary">Borrador</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($noticias->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No hay noticias</h4>
                    <p class="text-muted">Crea tu primera noticia para comenzar</p>
                    <a href="{{ route('admin.noticias.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Crear Noticia
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">ID</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Visitas</th>
                                <th>Estado</th>
                                <th>Última Actualización</th>
                                <th class="text-end px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($noticias as $noticia)
                                <tr>
                                    <td class="px-4 text-muted">#{{ $noticia->id }}</td>
                                    <td>
                                        <div class="fw-medium">{{ Str::limit($noticia->titulo, 45) }}</div>
                                        @if($noticia->imagen)
                                            <small class="text-success">
                                                <i class="bi bi-image me-1"></i>Con imagen
                                            </small>
                                        @else
                                            <small class="text-muted">
                                                <i class="bi bi-image me-1"></i>Sin imagen
                                            </small>
                                        @endif
                                        @if($noticia->destacada)
                                            <span class="badge bg-warning text-dark ms-1">
                                                <i class="bi bi-star me-1"></i>Destacada
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $noticia->categoria }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <i class="bi bi-eye me-1"></i>{{ number_format($noticia->visitas) }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.noticias.toggle', $noticia->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm {{ $noticia->publicada ? 'btn-success' : 'btn-secondary' }}"
                                                    title="{{ $noticia->publicada ? 'Click para marcar como borrador' : 'Click para publicar' }}">
                                                <i class="bi {{ $noticia->publicada ? 'bi-check-circle' : 'bi-circle' }} me-1"></i>
                                                {{ $noticia->publicada ? 'Publicada' : 'Borrador' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $noticia->created_at->format('d/m/Y') }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $noticia->created_at->format('H:i') }}
                                        </small>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('noticias.show', $noticia->id) }}" 
                                               class="btn btn-sm btn-outline-info"
                                               title="Ver noticia"
                                               target="_blank">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.noticias.edit', $noticia->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.noticias.destroy', $noticia->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Estás seguro de eliminar esta noticia?')">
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

    <div class="mt-4">
        <a href="/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al inicio
        </a>
    </div>
</div>
@endsection
