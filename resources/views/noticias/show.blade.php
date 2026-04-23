@extends('layouts.main')

@section('title', $noticia->titulo . ' - Radio Noticiero')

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

    function formatDateSpanish($date) {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        $dia = $date->format('d');
        $mes = $meses[(int)$date->format('m')];
        $anio = $date->format('Y');
        return $dia . ' de ' . $mes . ', ' . $anio;
    }
@endphp

<div class="bg-white border-bottom py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="/" class="text-decoration-none">
                        <i class="bi bi-house-door me-1"></i>Inicio
                    </a>
                </li>
                <li class="breadcrumb-item active">{{ Str::limit($noticia->titulo, 30) }}</li>
            </ol>
        </nav>
    </div>
</div>

<article class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <header class="mb-4">
                <span class="badge badge-category {{ getBadgeClass($noticia->categoria) }} mb-2 mb-md-3">
                    <i class="bi bi-tag me-1"></i>{{ $noticia->categoria }}
                </span>
                <h1 class="h2 h-md-1 fw-bold mb-2 mb-md-3">{{ $noticia->titulo }}</h1>
                <div class="d-flex flex-wrap gap-2 gap-md-3 text-muted small">
                    <span>
                        <i class="bi bi-calendar3 me-2"></i>
                        {{ formatDateSpanish($noticia->created_at) }}
                    </span>
                    <span>
                        <i class="bi bi-clock me-2"></i>
                        {{ $noticia->created_at->format('H:i') }} hrs
                    </span>
                    @if($noticia->visitas)
                    <span>
                        <i class="bi bi-eye me-2"></i>
                        {{ number_format($noticia->visitas) }} vistas
                    </span>
                    @endif
                    @if($noticia->autor)
                    <span>
                        <i class="bi bi-person me-2"></i>
                        {{ $noticia->autor }}
                    </span>
                    @endif
                    @if($noticia->fuente)
                    <span>
                        <i class="bi bi-link-45deg me-2"></i>
                        {{ $noticia->fuente }}
                    </span>
                    @endif
                </div>
            </header>

            @if($noticia->imagen)
                <figure class="mb-4">
                    <img src="{{ asset('storage/' . $noticia->imagen) }}" 
                         class="img-fluid rounded-3 w-100" 
                         alt="{{ $noticia->titulo }}"
                         style="max-height: 500px; object-fit: cover; width: 100%;">
                </figure>
            @endif

            @if($noticia->video_url)
                <div class="mb-4">
                    @php
                        $videoUrl = $noticia->video_url;
                        $videoId = '';
                        
                        if (strpos($videoUrl, 'youtube.com') !== false || strpos($videoUrl, 'youtu.be') !== false) {
                            if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                            }
                        } elseif (strpos($videoUrl, 'vimeo.com') !== false) {
                            if (preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches)) {
                                $videoId = $matches[1];
                                $embedUrl = 'https://player.vimeo.com/video/' . $videoId;
                            }
                        }
                    @endphp
                    
                    @if(!empty($embedUrl))
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $embedUrl }}" 
                                    title="{{ $noticia->titulo }}" 
                                    allowfullscreen 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                            </iframe>
                        </div>
                    @else
                        <a href="{{ $videoUrl }}" target="_blank" class="btn btn-danger">
                            <i class="bi bi-play-circle me-2"></i>Ver Video
                        </a>
                    @endif
                </div>
            @endif

            <div class="content-noticia">
                {!! $noticia->contenido !!}
            </div>

            @if($noticia->hashtags)
            <div class="mb-4">
                @php
                    $hashtagsArray = explode(' ', trim($noticia->hashtags));
                @endphp
                @foreach($hashtagsArray as $tag)
                    @if(trim($tag))
                    <span class="badge bg-light text-dark me-1 mb-1">
                        <i class="bi bi-hash me-1"></i>{{ trim($tag, '#') }}
                    </span>
                    @endif
                @endforeach
            </div>
            @endif

            <hr class="my-5">

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <a href="/" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Volver a noticias
                </a>
                <div class="d-flex gap-2">
                    <span class="text-muted align-self-center">Compartir:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode(Str::limit(strip_tags($noticia->contenido), 200)) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-info">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($noticia->titulo . ' - ' . request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <button onclick="copiarEnlace()" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-link-45deg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</article>

<script>
    function copiarEnlace() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Enlace copiado al portapapeles');
        });
    }
</script>
@endsection
