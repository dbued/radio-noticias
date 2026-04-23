@extends('layouts.main')

@section('title', 'Sobre Nosotros - Radio Noticiero')

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white mb-2">
                    <i class="bi bi-people me-3"></i>Sobre Nosotros
                </h1>
                <p class="lead text-white-50 mb-0">Conoce más sobre nuestra radio cristiana</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    @if($historia)
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">
                    <h2 class="fw-bold mb-4 text-primary">
                        <i class="bi bi-clock-history me-2"></i>Nuestra Historia
                    </h2>
                    <div class="content-noticia">
                        {!! nl2br(e($historia)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-4 mb-5">
        @if($mision)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-bullseye me-2"></i>Misión
                    </h3>
                    <p class="mb-0">{{ $mision }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($vision)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3 text-info">
                        <i class="bi bi-eye me-2"></i>Visión
                    </h3>
                    <p class="mb-0">{{ $vision }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    @if(!$mision && !$vision && !$historia)
    <div class="text-center py-5">
        <i class="bi bi-info-circle display-1 text-muted"></i>
        <h3 class="mt-3 text-muted">Información no disponible</h3>
        <p class="text-muted">La información sobre nosotros aún no ha sido configurada.</p>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-primary mt-2">
            <i class="bi bi-gear me-2"></i>Configurar desde Admin
        </a>
    </div>
    @endif

    <div class="text-center mt-4">
        <a href="/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al inicio
        </a>
    </div>
</div>
@endsection