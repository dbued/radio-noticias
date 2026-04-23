@extends('layouts.main')

@section('title', 'Verso del Día - ' . config('app.name'))

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white mb-2">
                    <i class="bi bi-book me-3"></i>Verso del Día
                </h1>
                <p class="lead text-white-50 mb-0">Palabra de Dios para hoy</p>
            </div>
            <div class="col-lg-4 text-lg-end d-none d-lg-block">
                <i class="bi bi-book display-1 text-white opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    @if($error)
        <div class="alert alert-warning" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ $error }}
            <p class="mb-0 mt-2"><small>El versículo de hoy:</small></p>
        </div>
    @endif

    @if(!$verso)
        <div class="text-center py-5">
            <i class="bi bi-book display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">No hay verso disponible</h3>
            <p class="text-muted">Pronto publicaremos el verso del día.</p>
        </div>
    @else
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow">
                    <div class="card-body p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <span class="badge bg-primary fs-6 mb-3">
                                <i class="bi bi-bookmark me-1"></i>{{ $verso->referencia ?? ($verso->libro . ' ' . $verso->capitulo . ':' . $verso->versiculo) }}
                            </span>
                        </div>
                        
                        <blockquote class="blockquote text-center mb-4">
                            <p class="fs-4 fw-semibold fst-italic content-noticia" style="line-height: 1.8;">
                                "{{ $verso->contenido }}"
                            </p>
                        </blockquote>
                        
                        <div class="text-center mt-4">
                            <span class="badge bg-secondary">
                                <i class="bi bi-calendar me-1"></i>{{ now()->format('d/m/Y') }}
                            </span>
                        </div>

                        <div class="text-center mt-4">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Compartir en Facebook">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($verso->contenido . ' - ' . $verso->referencia) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Compartir en Twitter/X">
                                    <i class="bi bi-twitter-x"></i>
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($verso->contenido . ' - ' . $verso->referencia . ' ' . request()->fullUrl()) }}" target="_blank" class="btn btn-sm btn-outline-success" title="Compartir en WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <button onclick="copiarEnlace()" class="btn btn-sm btn-outline-secondary" title="Copiar enlace">
                                    <i class="bi bi-link-45deg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function copiarEnlace() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            alert('Enlace copiado al portapapeles');
        });
    }
</script>
@endsection