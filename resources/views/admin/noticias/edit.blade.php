@extends('layouts.main')

@section('title', 'Editar Noticia - Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('admin.noticias.index') }}" class="btn btn-outline-secondary me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h1 class="h3 fw-bold mb-0">
                        <i class="bi bi-pencil text-primary me-2"></i>Editar Noticia
                    </h1>
                    <p class="text-muted mb-0">Actualiza la información de la noticia</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.noticias.update', $noticia->id) }}" 
                          method="POST" 
                          enctype="multipart/form-data" 
                          id="noticiaForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="titulo" class="form-label fw-semibold">
                                <i class="bi bi-type-h1 me-2"></i>Título de la Noticia
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('titulo') is-invalid @enderror" 
                                   id="titulo" 
                                   name="titulo" 
                                   value="{{ old('titulo', $noticia->titulo) }}"
                                   placeholder="Ingresa el título de la noticia"
                                   required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="resumen" class="form-label fw-semibold">
                                <i class="bi bi-text-indent-left me-2"></i>Resumen
                            </label>
                            <textarea class="form-control" 
                                     id="resumen" 
                                     name="resumen" 
                                     rows="3"
                                     placeholder="Breve descripción de la noticia">{{ old('resumen', $noticia->resumen ?? '') }}</textarea>
                            <small class="text-muted">Extractor que aparece en las listas de noticias (máx. 200 caracteres)</small>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="autor" class="form-label fw-semibold">
                                    <i class="bi bi-person me-2"></i>Autor
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="autor" 
                                       name="autor" 
                                       value="{{ old('autor', $noticia->autor ?? 'Administración') }}"
                                       placeholder="Nombre del autor">
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="fuente" class="form-label fw-semibold">
                                    <i class="bi bi-link-45deg me-2"></i>Fuente
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="fuente" 
                                       name="fuente" 
                                       value="{{ old('fuente', $noticia->fuente ?? '') }}"
                                       placeholder="URL de la fuente">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="categoria" class="form-label fw-semibold">
                                    <i class="bi bi-tag me-2"></i>Categoría
                                </label>
                                <select class="form-select select2" id="categoria" name="categoria" required>
                                    <option value="Iglesia" {{ $noticia->categoria == 'Iglesia' ? 'selected' : '' }}>⛪ Iglesia</option>
                                    <option value="Predicas" {{ $noticia->categoria == 'Predicas' ? 'selected' : '' }}>🗣️ Predicas</option>
                                    <option value="Musica Cristiana" {{ $noticia->categoria == 'Musica Cristiana' ? 'selected' : '' }}>🎵 Musica Cristiana</option>
                                    <option value="Devocional" {{ $noticia->categoria == 'Devocional' ? 'selected' : '' }}>📖 Devocional</option>
                                    <option value="Eventos" {{ $noticia->categoria == 'Eventos' ? 'selected' : '' }}>📅 Eventos</option>
                                    <option value="Misiones" {{ $noticia->categoria == 'Misiones' ? 'selected' : '' }}>🌍 Misiones</option>
                                    <option value="Ministerio" {{ $noticia->categoria == 'Ministerio' ? 'selected' : '' }}>✝️ Ministerio</option>
                                    <option value="Niños" {{ $noticia->categoria == 'Niños' ? 'selected' : '' }}>👧 Niños</option>
                                    <option value="Jovenes" {{ $noticia->categoria == 'Jovenes' ? 'selected' : '' }}>🎸 Jóvenes</option>
                                    <option value="Mujeres" {{ $noticia->categoria == 'Mujeres' ? 'selected' : '' }}>👩 Mujeres</option>
                                    <option value="Familia" {{ $noticia->categoria == 'Familia' ? 'selected' : '' }}>👨‍👩‍👧 Familia</option>
                                    <option value="Salud" {{ $noticia->categoria == 'Salud' ? 'selected' : '' }}>💊 Salud</option>
                                    <option value="Educacion" {{ $noticia->categoria == 'Educacion' ? 'selected' : '' }}>🎓 Educación</option>
                                    <option value="Nacional" {{ $noticia->categoria == 'Nacional' ? 'selected' : '' }}>🏠 Nacional</option>
                                    <option value="Internacional" {{ $noticia->categoria == 'Internacional' ? 'selected' : '' }}>🌍 Internacional</option>
                                    <option value="Deportes" {{ $noticia->categoria == 'Deportes' ? 'selected' : '' }}>⚽ Deportes</option>
                                    <option value="general" {{ $noticia->categoria == 'general' ? 'selected' : '' }}>📰 General</option>
                                </select>
                                @error('categoria')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="hashtags" class="form-label fw-semibold">
                                    <i class="bi bi-hash me-2"></i>Hashtags
                                </label>
                                <input type="text" 
                                       class="form-control @error('hashtags') is-invalid @enderror" 
                                       id="hashtags" 
                                       name="hashtags" 
                                       value="{{ old('hashtags', $noticia->hashtags ?? '') }}"
                                       placeholder="#noticia #urgente #local">
                                @error('hashtags')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Separados por espacios (ej: #noticia #deporte)</small>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label for="imagen" class="form-label fw-semibold">
                                    <i class="bi bi-image me-2"></i>Imagen Destacada
                                </label>
                                @if($noticia->imagen)
                                    <div class="mb-2 p-2 border rounded bg-light d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/' . $noticia->imagen) }}" 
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
                        </div>

                        <div class="mb-4">
                            <label for="video_url" class="form-label fw-semibold">
                                <i class="bi bi-play-circle me-2"></i>URL del Video
                            </label>
                            <input type="url" 
                                   class="form-control" 
                                   id="video_url" 
                                   name="video_url" 
                                   value="{{ old('video_url', $noticia->video_url ?? '') }}"
                                   placeholder="https://youtube.com/watch?v=... o https://youtu.be/...">
                            <small class="text-muted">Ingresa el enlace de YouTube o Vimeo</small>
                        </div>

                        <div class="mb-4">
                            <label for="contenido" class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph me-2"></i>Contenido de la Noticia
                            </label>
                            <div id="editor" style="height: 300px;">{!! old('contenido', $noticia->contenido) !!}</div>
                            <input type="hidden" name="contenido" id="contenido">
                            @error('contenido')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="publicada" 
                                       name="publicada" 
                                       value="1" 
                                       {{ $noticia->publicada ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="publicada">
                                    <i class="bi bi-globe me-2"></i>Noticia publicada
                                </label>
                                <p class="text-muted small mb-0">
                                    {{ $noticia->publicada ? 'La noticia es visible para todos los usuarios' : 'La noticia está como borrador, no visible públicamente' }}
                                </p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="destacada" 
                                       name="destacada" 
                                       value="1" 
                                       {{ $noticia->destacada ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="destacada">
                                    <i class="bi bi-star me-2"></i>Noticia destacada
                                </label>
                                <p class="text-muted small mb-0">Aparecerá en la sección de noticias principales</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="fecha_publicacion" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event me-2"></i>Fecha de Publicación
                            </label>
                            <input type="datetime-local" 
                                   class="form-control" 
                                   id="fecha_publicacion" 
                                   name="fecha_publicacion" 
                                   value="{{ old('fecha_publicacion', $noticia->fecha_publicacion ? $noticia->fecha_publicacion->format('Y-m-d\TH:i') : '') }}">
                            <small class="text-muted">Deja vacío para publicar inmediatamente</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.noticias.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Actualizar Noticia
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

var quill = new Quill('#editor', {
    theme: 'snow',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'align': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            ['link'],
            ['clean']
        ]
    },
    placeholder: 'Escribe el contenido de la noticia aquí...'
});

document.getElementById('noticiaForm').onsubmit = function() {
    document.getElementById('contenido').value = quill.root.innerHTML;
};
</script>
@endsection
