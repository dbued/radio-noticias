@extends('layouts.main')

@section('title', 'Nueva Noticia - Admin')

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
                        <i class="bi bi-plus-circle text-success me-2"></i>Nueva Noticia
                    </h1>
                    <p class="text-muted mb-0">Crea una nueva noticia para el sitio</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.noticias.store') }}" method="POST" enctype="multipart/form-data" id="noticiaForm">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="titulo" class="form-label fw-semibold">
                                <i class="bi bi-type-h1 me-2"></i>Título de la Noticia
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="titulo" 
                                   name="titulo" 
                                   value="{{ old('titulo') }}"
                                   placeholder="Ingresa el título de la noticia"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="resumen" class="form-label fw-semibold">
                                <i class="bi bi-text-indent-left me-2"></i>Resumen
                            </label>
                            <textarea class="form-control" 
                                     id="resumen" 
                                     name="resumen" 
                                     rows="3"
                                     placeholder="Breve descripción de la noticia">{{ old('resumen') }}</textarea>
                            <small class="text-muted">Extracto que aparece en las listas de noticias</small>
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
                                       value="{{ old('autor', 'Administración') }}"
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
                                       value="{{ old('fuente') }}"
                                       placeholder="URL de la fuente">
                            </div>
                        </div>

<div class="row mb-4">
                            <div class="col-md-6">
                                <label for="categoria" class="form-label fw-semibold">
                                    <i class="bi bi-tag me-2"></i>Categoría
                                </label>
                                <select class="form-select select2" id="categoria" name="categoria" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="Iglesia">⛪ Iglesia</option>
                                    <option value="Predicas">🗣️ Predicas</option>
                                    <option value="Musica Cristiana">🎵 Musica Cristiana</option>
                                    <option value="Devocional">📖 Devocional</option>
                                    <option value="Eventos">📅 Eventos</option>
                                    <option value="Misiones">🌍 Misiones</option>
                                    <option value="Ministerio">✝️ Ministerio</option>
                                    <option value="Niños">👧 Niños</option>
                                    <option value="Jovenes">🎸 Jóvenes</option>
                                    <option value="Mujeres">👩 Mujeres</option>
                                    <option value="Familia">👨‍👩‍👧 Familia</option>
                                    <option value="Salud">💊 Salud</option>
                                    <option value="Educacion">🎓 Educación</option>
                                    <option value="Nacional">🏠 Nacional</option>
                                    <option value="Internacional">🌍 Internacional</option>
                                    <option value="Deportes">⚽ Deportes</option>
                                    <option value="general">📰 General</option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="imagen" class="form-label fw-semibold">
                                    <i class="bi bi-image me-2"></i>Imagen
                                </label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="hashtags" class="form-label fw-semibold">
                                    <i class="bi bi-hash me-2"></i>Hashtags
                                </label>
                                <input type="text" class="form-control" id="hashtags" name="hashtags" value="{{ old('hashtags') }}" placeholder="#noticia #urgente">
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <label for="video_url" class="form-label fw-semibold">
                                    <i class="bi bi-play-circle me-2"></i>URL del Video
                                </label>
                                <input type="url" 
                                       class="form-control" 
                                       id="video_url" 
                                       name="video_url" 
                                       value="{{ old('video_url') }}"
                                       placeholder="https://youtube.com/watch?v=...">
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
                                   value="{{ old('fecha_publicacion') }}">
                            <small class="text-muted">Deja vacío para publicar inmediatamente</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-text-paragraph me-2"></i>Contenido
                            </label>
                            <div id="editor" style="height: 250px;"></div>
                            <input type="hidden" name="contenido" id="contenido">
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="publicada" name="publicada" value="1" {{ old('publicada') ? 'checked' : '' }}>
                                <label class="form-check-label" for="publicada">Publicar inmediatamente</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="destacada" name="destacada" value="1" {{ old('destacada') ? 'checked' : '' }}>
                                <label class="form-check-label" for="destacada">Noticia destacada</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.noticias.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Crear Noticia</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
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
    }
});

document.getElementById('noticiaForm').onsubmit = function() {
    document.getElementById('contenido').value = quill.root.innerHTML;
};
</script>
@endsection