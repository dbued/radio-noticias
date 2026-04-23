@extends('layouts.main')

@section('title', 'Configuración - Admin')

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
                        <i class="bi bi-gear text-primary me-2"></i>Configuración
                    </h1>
                    <p class="text-muted mb-0">Administra la configuración de tu radio</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Radio Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-broadcast me-2 text-danger"></i>Configuración de Radio
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Logo Section -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-image me-2"></i>Logo de la Radio
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    @if($radioLogo)
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $radioLogo) }}" 
                                                 alt="Logo actual" 
                                                 class="img-thumbnail"
                                                 style="max-height: 120px; object-fit: contain;">
                                            <p class="text-success small mt-1">
                                                <i class="bi bi-check-circle"></i> Logo actual
                                            </p>
                                        </div>
                                    @else
                                        <div class="text-center p-4 bg-light rounded">
                                            <i class="bi bi-image display-4 text-muted"></i>
                                            <p class="text-muted mb-0 small">Sin logo</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <input type="file" 
                                           class="form-control" 
                                           name="radio_logo" 
                                           accept="image/*"
                                           onchange="previewLogo(event)">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>Formatos: JPG, PNG, GIF. Máximo 2MB
                                    </small>
                                    <div id="logoPreview" class="mt-2 d-none">
                                        <img id="logoPreviewImg" class="img-thumbnail" style="max-height: 100px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label for="radio_nombre" class="form-label fw-semibold">
                                    <i class="bi bi-megaphone me-2"></i>Nombre de la Radio
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="radio_nombre" 
                                       name="radio_nombre" 
                                       value="{{ old('radio_nombre', $radioNombre) }}"
                                       placeholder="Ej: Radio Noticiero">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-chat-quote me-2"></i>Slogan
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="radio_slogan" 
                                       name="radio_slogan" 
                                       value="{{ old('radio_slogan', $radioSlogan) }}"
                                       placeholder="Ej: Tu fuente de noticias">
                            </div>
                            <div class="col-md-4 mt-3 mt-md-0">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-power me-2"></i>Estado
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input form-check-input-lg" 
                                           type="checkbox" 
                                           id="radio_estado" 
                                           name="radio_estado" 
                                           {{ $radioEstado === 'on' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="radio_estado">
                                        Radio en vivo
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="radio_link" class="form-label fw-semibold">
                                <i class="bi bi-link-45deg me-2"></i>Enlace de Streaming
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-music-note-beamed"></i>
                                </span>
                                <input type="url" 
                                       class="form-control" 
                                       id="radio_link" 
                                       name="radio_link" 
                                       value="{{ old('radio_link', $radioLink) }}"
                                       placeholder="https://stream.radio.com/live">
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>Pega aquí la URL de tu stream de radio (MP3, AAC, etc.)
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="radio_api_url" class="form-label fw-semibold">
                                <i class="bi bi-cloud-download me-2"></i>API de Ahora Playing
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-code-slash"></i>
                                </span>
                                <input type="url" 
                                       class="form-control" 
                                       id="radio_api_url" 
                                       name="radio_api_url" 
                                       value="{{ old('radio_api_url', $radioApiUrl ?? 'https://live.turadiotv.com/cp/get_info.php?p=8092') }}"
                                       placeholder="https://live.turadiotv.com/cp/get_info.php?p=8092">
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>URL de la API para obtener título y artista actual
                            </small>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            <i class="bi bi-share me-2"></i>Redes Sociales
                        </h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="facebook" class="form-label fw-semibold">
                                    <i class="bi bi-facebook me-2"></i>Facebook
                                </label>
                                <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $redes['facebook'] }}" placeholder="https://facebook.com/turadio">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="instagram" class="form-label fw-semibold">
                                    <i class="bi bi-instagram me-2"></i>Instagram
                                </label>
                                <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $redes['instagram'] }}" placeholder="https://instagram.com/turadio">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="twitter" class="form-label fw-semibold">
                                    <i class="bi bi-twitter-x me-2"></i>Twitter / X
                                </label>
                                <input type="url" class="form-control" id="twitter" name="twitter" value="{{ $redes['twitter'] }}" placeholder="https://x.com/turadio">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="youtube" class="form-label fw-semibold">
                                    <i class="bi bi-youtube me-2"></i>YouTube
                                </label>
                                <input type="url" class="form-control" id="youtube" name="youtube" value="{{ $redes['youtube'] }}" placeholder="https://youtube.com/@turadio">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="whatsapp" class="form-label fw-semibold">
                                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                                </label>
                                <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ $redes['whatsapp'] }}" placeholder="+50212345678">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tiktok" class="form-label fw-semibold">
                                    <i class="bi bi-tiktok me-2"></i>TikTok
                                </label>
                                <input type="url" class="form-control" id="tiktok" name="tiktok" value="{{ $redes['tiktok'] }}" placeholder="https://tiktok.com/@turadio">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">
                            <i class="bi bi-people me-2"></i>Sobre Nosotros
                        </h5>

                        <div class="mb-3">
                            <label for="mision" class="form-label fw-semibold">
                                <i class="bi bi-bullseye me-2"></i>Misión
                            </label>
                            <textarea class="form-control" id="mision" name="mision" rows="3" placeholder="Cuál es la misión de tu radio...">{{ $nosotros['mision'] }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="vision" class="form-label fw-semibold">
                                <i class="bi bi-eye me-2"></i>Visión
                            </label>
                            <textarea class="form-control" id="vision" name="vision" rows="3" placeholder="Cuál es la visión de tu radio...">{{ $nosotros['vision'] }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="historia" class="form-label fw-semibold">
                                <i class="bi bi-clock-history me-2"></i>Historia
                            </label>
                            <textarea class="form-control" id="historia" name="historia" rows="4" placeholder="Cuéntanos la historia de tu radio...">{{ $nosotros['historia'] }}</textarea>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-eye me-2"></i>Vista Previa
                    </h5>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="radio-preview p-4 rounded" style="background: linear-gradient(135deg, #1e3a5f 0%, #0d1b2a 100%);">
                        <div class="mb-3">
                            @if($radioLogo)
                                <img src="{{ asset('storage/' . $radioLogo) }}" 
                                     alt="{{ $radioNombre }}"
                                     style="max-height: 80px;"
                                     class="mb-3">
                            @else
                                <i class="bi bi-broadcast display-1 text-danger"></i>
                            @endif
                        </div>
                        <h4 class="text-white mb-2">{{ $radioNombre }}</h4>
                        <p class="text-white-50 mb-3">
                            {{ $radioEstado === 'on' ? '🔴 EN VIVO' : '⚫ RADIO APAGADA' }}
                        </p>
                        @if($radioEstado === 'on' && $radioLink)
                            <button class="btn btn-danger btn-lg" onclick="previewRadio()">
                                <i class="bi bi-play-fill me-2"></i>Escuchar Ahora
                            </button>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-play-fill me-2"></i>Radio no disponible
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function previewRadio() {
    const link = document.getElementById('radio_link').value;
    if (link) {
        window.open(link, '_blank');
    }
}

function previewLogo(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('logoPreviewImg');
        output.src = reader.result;
        document.getElementById('logoPreview').classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
