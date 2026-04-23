@extends('layouts.main')

@section('title', 'Noticias - Radio Noticiero')

@section('content')
@php
    function getBadgeClass($categoria) {
        return match(strtolower($categoria)) {
            'iglesia' => 'badge-primary',
            'predicas' => 'badge-success',
            'musica cristiana' => 'badge-info',
            'devocional' => 'badge-warning',
            'eventos' => 'badge-danger',
            'misiones' => 'badge-success',
            'ministerio' => 'badge-primary',
            'niños' => 'badge-info',
            'jovenes' => 'badge-warning',
            'mujeres' => 'badge-danger',
            'familia' => 'badge-primary',
            'salud' => 'badge-info',
            'educacion' => 'badge-success',
            'nacional' => 'badge-nacional',
            'internacional' => 'badge-internacional',
            'deportes' => 'badge-deportes',
            'cultura' => 'badge-cultura',
            'economía' => 'badge-economia',
            'tecnología' => 'badge-tecnologia',
            default => 'badge-general'
        };
    }
    
    function timeAgo($date) {
        $diff = now()->diff($date);
        if ($diff->y > 0) return $diff->y . ' año' . ($diff->y > 1 ? 's' : '') . ' atrás';
        if ($diff->m > 0) return $diff->m . ' mes' . ($diff->m > 1 ? 'es' : '') . ' atrás';
        if ($diff->d > 0) return $diff->d . ' día' . ($diff->d > 1 ? 's' : '') . ' atrás';
        if ($diff->h > 0) return $diff->h . ' hora' . ($diff->h > 1 ? 's' : '') . ' atrás';
        if ($diff->i > 0) return $diff->i . ' minut' . ($diff->i > 1 ? 'os' : 'o') . ' atrás';
        return 'recién publicadas';
    }

    function formatDateSpanishShort($date) {
        $meses = [1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'];
        return $date->format('d') . ' ' . $meses[(int)$date->format('m')];
    }
@endphp

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white mb-2">
                    <i class="bi bi-broadcast me-3"></i>Últimas Noticias
                </h1>
                <p class="lead text-white-50 mb-0">Mantente informado con las noticias más recientes</p>
            </div>
            <div class="col-lg-4 text-lg-end d-none d-lg-block">
                <i class="bi bi-newspaper display-1 text-white opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    @if($noticiasHoy->isEmpty() && $noticiasSemana->isEmpty() && $noticiasMes->isEmpty() && $noticiasAnteriores->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-newspaper display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">No hay noticias publicadas aún</h3>
            <p class="text-muted">Pronto tendremos las últimas noticias para ti.</p>
            <a href="{{ route('admin.noticias.index') }}" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle me-2"></i>Crear primera noticia
            </a>
        </div>
    @else
        @if($anuncios->isNotEmpty())
            <div class="col-12 mb-4">
                @foreach($anuncios as $anuncio)
                    @php
                        $sizeMap = ['small' => '80px', 'medium' => '120px', 'large' => '180px'];
                        $maxHeight = $sizeMap[$anuncio->tamano] ?? '120px';
                        $bgColor = $anuncio->color_fondo ?: '#ffffff';
                        $textColor = $anuncio->color_texto ?: '#212529';
                        $borderColor = $anuncio->color_borde ?: '#dee2e6';
                        $btnColor = $anuncio->color_boton ?: '#0d6efd';
                        $btnText = $anuncio->texto_boton ?: 'Ver más';
                        $style = "background-color: {$bgColor}; color: {$textColor}; border: 2px solid {$borderColor};";
                        $btnStyle = "background-color: {$btnColor}; color: white;";
                        $imgStyle = "max-height: {$maxHeight}; object-fit: cover; border-radius: 8px;";
                    @endphp
                    <a href="{{ $anuncio->enlace ?: '#' }}" target="{{ $anuncio->enlace ? '_blank' : '_self' }}" class="text-decoration-none d-block mb-3">
                        @if($anuncio->tipo === 'banner' && $anuncio->imagen)
                            <img src="{{ asset('storage/' . $anuncio->imagen) }}" alt="{{ $anuncio->titulo }}" class="img-fluid w-100" style="{{ $imgStyle }}">
                        @else
                            <div style="{{ $style }}" class="p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $anuncio->titulo }}</strong>
                                        @if($anuncio->contenido)
                                            <p class="mb-0 small mt-1">{{ $anuncio->contenido }}</p>
                                        @endif
                                    </div>
                                    @if($anuncio->enlace)
                                    <span style="{{ $btnStyle }}" class="btn btn-sm">{{ $btnText }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif

        @if($noticiasHoy->isNotEmpty())
            <div class="mb-4">
                <h4 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-calendar-check me-2"></i>Hoy
                </h4>
                <div class="row g-4">
                    @foreach($noticiasHoy as $noticia)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100">
                                @if($noticia->imagen)
                                    <img src="{{ asset('storage/' . $noticia->imagen) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-white display-5"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge badge-category {{ getBadgeClass($noticia->categoria) }} mb-2">{{ $noticia->categoria }}</span>
                                    <h5 class="card-title fw-bold mb-2">{{ $noticia->titulo }}</h5>
                                    <p class="card-text text-muted flex-grow-1 small">{{ Str::limit(strip_tags($noticia->contenido), 100) }}</p>
                                    <a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-outline-primary btn-sm mt-auto">Leer más</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($noticiasSemana->isNotEmpty())
            <div class="mb-4">
                <h4 class="fw-bold mb-3 text-info">
                    <i class="bi bi-calendar-range me-2"></i>Esta Semana
                </h4>
                <div class="row g-4">
                    @foreach($noticiasSemana as $noticia)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100">
                                @if($noticia->imagen)
                                    <img src="{{ asset('storage/' . $noticia->imagen) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-white display-5"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge badge-category {{ getBadgeClass($noticia->categoria) }} mb-2">{{ $noticia->categoria }}</span>
                                    <h5 class="card-title fw-bold mb-2">{{ $noticia->titulo }}</h5>
                                    <p class="card-text text-muted flex-grow-1 small">{{ Str::limit(strip_tags($noticia->contenido), 100) }}</p>
                                    <a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-outline-primary btn-sm mt-auto">Leer más</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($noticiasMes->isNotEmpty())
            <div class="mb-4">
                <h4 class="fw-bold mb-3 text-warning">
                    <i class="bi bi-calendar-month me-2"></i>Este Mes
                </h4>
                <div class="row g-4">
                    @foreach($noticiasMes as $noticia)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100">
                                @if($noticia->imagen)
                                    <img src="{{ asset('storage/' . $noticia->imagen) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-white display-5"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge badge-category {{ getBadgeClass($noticia->categoria) }} mb-2">{{ $noticia->categoria }}</span>
                                    <h5 class="card-title fw-bold mb-2">{{ $noticia->titulo }}</h5>
                                    <p class="card-text text-muted flex-grow-1 small">{{ Str::limit(strip_tags($noticia->contenido), 100) }}</p>
                                    <a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-outline-primary btn-sm mt-auto">Leer más</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($noticiasAnteriores->isNotEmpty())
            <div class="mb-4">
                <h4 class="fw-bold mb-3 text-secondary">
                    <i class="bi bi-archive me-2"></i>Archivo
                </h4>
                <div class="row g-4">
                    @foreach($noticiasAnteriores as $noticia)
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100">
                                @if($noticia->imagen)
                                    <img src="{{ asset('storage/' . $noticia->imagen) }}" class="card-img-top" alt="{{ $noticia->titulo }}">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-white display-5"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge badge-category {{ getBadgeClass($noticia->categoria) }} mb-2">{{ $noticia->categoria }}</span>
                                    <h5 class="card-title fw-bold mb-2">{{ $noticia->titulo }}</h5>
                                    <p class="card-text text-muted flex-grow-1 small">{{ Str::limit(strip_tags($noticia->contenido), 100) }}</p>
                                    <a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-outline-primary btn-sm mt-auto">Leer más</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
@endsection