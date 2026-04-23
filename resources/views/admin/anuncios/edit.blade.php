@extends('layouts.main')

@section('title', 'Editar Anuncio - Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.anuncios.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h1 class="h3 fw-bold mb-0">
                        <i class="bi bi-pencil text-primary me-2"></i>Editar Anuncio
                    </h1>
                    <p class="text-muted mb-0">Actualiza la información del anuncio</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.anuncios.update', $anuncio->id) }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="titulo" class="form-label fw-semibold">
                                <i class="bi bi-type-h1 me-2"></i>Título del Anuncio
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('titulo') is-invalid @enderror" 
                                   id="titulo" 
                                   name="titulo" 
                                   value="{{ old('titulo', $anuncio->titulo) }}"
                                   placeholder="Ingresa el título del anuncio"
                                   required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="tipo" class="form-label fw-semibold">
                                    <i class="bi bi-tag me-2"></i>Tipo de Anuncio
                                </label>
                                <select class="form-select @error('tipo') is-invalid @enderror" 
                                        id="tipo" 
                                        name="tipo" 
                                        required
                                        onchange="toggleAnuncioFields()">
                                    <option value="banner" {{ $anuncio->tipo == 'banner' ? 'selected' : '' }}>
                                        🖼️ Banner (con imagen)
                                    </option>
                                    <option value="texto" {{ $anuncio->tipo == 'texto' ? 'selected' : '' }}>
                                        📝 Texto
                                    </option>
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="posicion" class="form-label fw-semibold">
                                    <i class="bi bi-layout-sidebar me-2"></i>Posición
                                </label>
                                <select class="form-select @error('posicion') is-invalid @enderror" 
                                        id="posicion" 
                                        name="posicion" 
                                        required>
                                    <option value="header" {{ $anuncio->posicion == 'header' ? 'selected' : '' }}>
                                        ⬆️ Header (arriba)
                                    </option>
                                    <option value="sidebar" {{ $anuncio->posicion == 'sidebar' ? 'selected' : '' }}>
                                        ▢ Sidebar (lateral)
                                    </option>
                                    <option value="entre_noticias" {{ $anuncio->posicion == 'entre_noticias' ? 'selected' : '' }}>
                                        📰 Entre Noticias
                                    </option>
                                    <option value="footer" {{ $anuncio->posicion == 'footer' ? 'selected' : '' }}>
                                        ⬇️ Footer (abajo)
                                    </option>
                                </select>
                                @error('posicion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4" id="imagenField">
                            @if($anuncio->imagen)
                                <div class="mb-2 p-2 border rounded bg-light d-flex align-items-center gap-3">
                                    <img src="{{ asset('storage/' . $anuncio->imagen) }}" 
                                         alt="Imagen actual" 
                                         class="rounded"
                                         style="width: 80px; height: 60px; object-fit: cover;">
                                    <div>
                                        <span class="badge bg-success mb-1">
                                            <i class="bi bi-check me-1"></i>Imagen actual
                                        </span>
                                        <p class="text-muted small mb-0">Sube una nueva para reemplazar</p>
                                    </div>
                                </div>
                            @endif
                            <label for="imagen" class="form-label fw-semibold">
                                <i class="bi bi-image me-2"></i>Imagen del Banner
                            </label>
                            <input type="file" 
                                   class="form-control @error('imagen') is-invalid @enderror" 
                                   id="imagen" 
                                   name="imagen" 
                                   accept="image/*"
                                   onchange="previewImage(event)">
                            @error('imagen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Formatos: JPG, PNG, GIF. Máximo 2MB</small>
                            
                            <div id="imagePreview" class="mt-2 d-none">
                                <img id="previewImg" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="contenido" class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph me-2"></i>Contenido (opcional)
                            </label>
                            <textarea class="form-control @error('contenido') is-invalid @enderror" 
                                      id="contenido" 
                                      name="contenido" 
                                      rows="3"
                                      placeholder="Texto adicional del anuncios...">{{ old('contenido', $anuncio->contenido) }}</textarea>
                            @error('contenido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Para anuncios de tipo texto</small>
                        </div>

                        <div class="mb-4">
                            <label for="enlace" class="form-label fw-semibold">
                                <i class="bi bi-link-45deg me-2"></i>Enlace (opcional)
                            </label>
                            <input type="url" 
                                   class="form-control @error('enlace') is-invalid @enderror" 
                                   id="enlace" 
                                   name="enlace" 
                                   value="{{ old('enlace', $anuncio->enlace) }}"
                                   placeholder="https://ejemplo.com">
                            @error('enlace')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">URL a la que redirigirá al hacer clic</small>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="fecha_inicio" class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-2"></i>Fecha de Inicio (opcional)
                                </label>
                                <input type="date" 
                                       class="form-control" 
                                       id="fecha_inicio" 
                                       name="fecha_inicio" 
                                       value="{{ old('fecha_inicio', $anuncio->fecha_inicio) }}">
                                <small class="text-muted">Dejar vacío para mostrar inmediatamente</small>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="fecha_fin" class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-2"></i>Fecha de Fin (opcional)
                                </label>
                                <input type="date" 
                                       class="form-control" 
                                       id="fecha_fin" 
                                       name="fecha_fin" 
                                       value="{{ old('fecha_fin', $anuncio->fecha_fin) }}">
                                <small class="text-muted">Dejar vacío para mostrar siempre</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="activo" 
                                       name="activo" 
                                       value="1" 
                                       {{ $anuncio->activo ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="activo">
                                    <i class="bi bi-globe me-2"></i>Anuncio activo
                                </label>
                                <p class="text-muted small mb-0">
                                    {{ $anuncio->activo ? 'El anuncio es visible para todos los usuarios' : 'El anuncio está desactivado, no visible públicamente' }}
                                </p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            <i class="bi bi-palette me-2"></i>Diseño y Colores
                        </h5>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="estilo" class="form-label fw-semibold">
                                    <i class="bi bi-brush me-2"></i>Estilo
                                </label>
                                <select class="form-select" id="estilo" name="estilo">
                                    <option value="normal" {{ $anuncio->estilo == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="moderno" {{ $anuncio->estilo == 'moderno' ? 'selected' : '' }}>Moderno</option>
                                    <option value="minimalista" {{ $anuncio->estilo == 'minimalista' ? 'selected' : '' }}>Minimalista</option>
                                    <option value="gradiente" {{ $anuncio->estilo == 'gradiente' ? 'selected' : '' }}>Gradiente</option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="tamano" class="form-label fw-semibold">
                                    <i class="bi bi-arrows-angle-expand me-2"></i>Tamaño
                                </label>
                                <select class="form-select" id="tamano" name="tamano">
                                    <option value="small" {{ $anuncio->tamano == 'small' ? 'selected' : '' }}>Pequeño</option>
                                    <option value="medium" {{ $anuncio->tamano == 'medium' ? 'selected' : '' }}>Mediano</option>
                                    <option value="large" {{ $anuncio->tamano == 'large' ? 'selected' : '' }}>Grande</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="color_fondo" class="form-label fw-semibold">
                                    <i class="bi bi-paint-bucket me-2"></i>Color de Fondo
                                </label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="color_fondo" name="color_fondo" value="{{ $anuncio->color_fondo ?: '#ffffff' }}">
                                </div>
                            </div>
                            <div class="col-md-3 mt-3 mt-md-0">
                                <label for="color_texto" class="form-label fw-semibold">
                                    <i class="bi bi-type me-2"></i>Color de Texto
                                </label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="color_texto" name="color_texto" value="{{ $anuncio->color_texto ?: '#212529' }}">
                                </div>
                            </div>
                            <div class="col-md-3 mt-3 mt-md-0">
                                <label for="color_borde" class="form-label fw-semibold">
                                    <i class="bi bi-border me-2"></i>Color de Borde
                                </label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="color_borde" name="color_borde" value="{{ $anuncio->color_borde ?: '#dee2e6' }}">
                                </div>
                            </div>
                            <div class="col-md-3 mt-3 mt-md-0">
                                <label for="color_boton" class="form-label fw-semibold">
                                    <i class="bi bi-hand-index me-2"></i>Color de Botón
                                </label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="color_boton" name="color_boton" value="{{ $anuncio->color_boton ?: '#0d6efd' }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="texto_boton" class="form-label fw-semibold">
                                <i class="bi bi-chat-left-text me-2"></i>Texto del Botón
                            </label>
                            <input type="text" class="form-control" id="texto_boton" name="texto_boton" value="{{ $anuncio->texto_boton ?: 'Ver más' }}" placeholder="Ej: Ver más, Visitar, Comprar ahora">
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.anuncios.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Actualizar Anuncio
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('previewImg');
        output.src = reader.result;
        document.getElementById('imagePreview').classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}

function toggleAnuncioFields() {
    const tipo = document.getElementById('tipo').value;
    const imagenField = document.getElementById('imagenField');
    
    if (tipo === 'texto') {
        imagenField.style.display = 'none';
    } else {
        imagenField.style.display = 'block';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleAnuncioFields();
});
</script>
@endsection