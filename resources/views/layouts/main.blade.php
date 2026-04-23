@php
    use App\Models\Anuncio;
    use App\Models\Setting;
    $currentRoute = Route::currentRouteName();
    $isAdmin = Str::startsWith($currentRoute, 'admin.');
    $radioNombre = \App\Models\Setting::get('radio_nombre', 'Radio Noticiero');
    $radioSlogan = \App\Models\Setting::get('radio_slogan', '');
    $radioLink = \App\Models\Setting::get('radio_link', '');
    $radioEstado = \App\Models\Setting::get('radio_estado', 'off');
    $radioLogo = \App\Models\Setting::get('radio_logo', '');
    $radioApiUrl = \App\Models\Setting::get('radio_api_url', 'https://live.turadiotv.com/cp/get_info.php?p=8092');
    $facebook = Setting::get('facebook', '');
    $twitter = Setting::get('twitter', '');
    $instagram = Setting::get('instagram', '');
    $youtube = Setting::get('youtube', '');
    $whatsapp = Setting::get('whatsapp', '');
    $tiktok = Setting::get('tiktok', '');
    $categoria = request()->get('cat', '');
    if (!$isAdmin) {
        $anunciosHeader = Anuncio::where('activo', true)
            ->where('posicion', 'header')
            ->where(function ($q) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            })
            ->get();
        $anunciosSidebar = Anuncio::where('activo', true)
            ->where('posicion', 'sidebar')
            ->where(function ($q) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', now()->toDateString());
            })
            ->get();
    } else {
        $anunciosHeader = collect();
        $anunciosSidebar = collect();
    }
@endphp

<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $radioNombre }} - Las últimas noticias de tu estación de radio favorita">
    <title>@yield('title', $radioNombre)</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap5-theme@1.1.1/dist/select2-bootstrap5-theme.min.css" rel="stylesheet">
    
    <!-- Quill Editor -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #1e3a5f;
            --secondary-color: #e63946;
            --accent-color: #457b9d;
            --dark-bg: #0d1b2a;
            --light-bg: #f8f9fa;
            --card-bg: #ffffff;
            --text-primary: #212529;
            --text-secondary: #6c757d;
        }

        [data-bs-theme="dark"] {
            --primary-color: #1e3a5f;
            --secondary-color: #e63946;
            --dark-bg: #0d1b2a;
            --light-bg: #1a1a2e;
            --card-bg: #16213e;
            --text-primary: #f8f9fa;
            --text-secondary: #adb5bd;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-primary);
            transition: background-color 0.3s, color 0.3s;
        }

        main {
            padding-bottom: 20px;
        }

        @if(!$isAdmin && $radioEstado === 'on' && $radioLink)
        main {
            padding-bottom: 100px;
        }
        @endif
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-bg) 100%);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--dark-bg) 100%);
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background-color: var(--card-bg);
            color: var(--text-primary);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .card-img-top {
            border-radius: 12px 12px 0 0;
            object-fit: cover;
            height: 220px;
        }
        
        .badge-category {
            font-weight: 500;
            padding: 0.4em 0.8em;
            border-radius: 20px;
        }
        
        .badge-nacional { background-color: #e63946; }
        .badge-internacional { background-color: #457b9d; }
        .badge-deportes { background-color: #2a9d8f; }
        .badge-cultura { background-color: #9b5de5; }
        .badge-economia { background-color: #f4a261; }
        .badge-tecnologia { background-color: #06d6a0; }
        .badge-general { background-color: #6c757d; }
        
        .badge-primary { background-color: #1e3a5f; }
        .badge-success { background-color: #28a745; }
        .badge-info { background-color: #17a2b8; }
        .badge-warning { background-color: #ffc107; color: #212529; }
        .badge-danger { background-color: #dc3545; }
        
        .select2-container--default .select2-selection--single {
            height: calc(1.5em + 0.75rem + 2px);
            padding: 0.375rem 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + 0.75rem);
        }
        
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #1e3a5f;
        }
        
        .categorias-footer li a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 3px 0;
            transition: color 0.2s;
        }
        .categorias-footer li a:hover {
            color: #fff;
        }
        .categorias-footer li a.text-warning {
            color: #ffc107 !important;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #c1121f;
            border-color: #c1121f;
        }
        
        .footer {
            background: var(--dark-bg);
            color: white;
            padding: 1.5rem 0;
            margin-top: 0;
            margin-bottom: 0;
        }
        
        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .noticia-featured {
            border-left: 4px solid var(--secondary-color);
        }

        .content-noticia {
            font-size: 1rem;
            line-height: 1.8;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .content-noticia img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .content-noticia p {
            margin-bottom: 1rem;
        }

        .content-noticia h1, .content-noticia h2, .content-noticia h3, 
        .content-noticia h4, .content-noticia h5, .content-noticia h6 {
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .content-noticia ul, .content-noticia ol {
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .content-noticia blockquote {
            border-left: 4px solid var(--secondary-color);
            padding-left: 1rem;
            margin: 1rem 0;
            font-style: italic;
            color: var(--text-secondary);
        }

        .content-noticia a {
            color: var(--secondary-color);
        }

        .content-noticia table {
            width: 100%;
            margin-bottom: 1rem;
            border-collapse: collapse;
        }

        @media (min-width: 768px) {
            .content-noticia {
                font-size: 1.125rem;
            }
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .table {
            color: var(--text-primary);
        }

        [data-bs-theme="dark"] .table thead {
            background-color: var(--dark-bg);
        }

        [data-bs-theme="dark"] .card-header {
            background-color: var(--dark-bg);
        }

        [data-bs-theme="dark"] .bg-light {
            background-color: var(--dark-bg) !important;
        }

        [data-bs-theme="dark"] .breadcrumb-item + .breadcrumb-item::before {
            color: var(--text-secondary);
        }

        [data-bs-theme="dark"] .breadcrumb-item a {
            color: var(--text-primary);
        }

        .theme-toggle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.1);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }

        .theme-toggle .bi-moon-fill {
            display: none;
        }

        [data-bs-theme="dark"] .theme-toggle .bi-sun-fill {
            display: none;
        }

        [data-bs-theme="dark"] .theme-toggle .bi-moon-fill {
            display: inline-block;
        }

        .status-published {
            background-color: #198754;
        }
        
        .status-draft {
            background-color: #6c757d;
        }

        /* Radio Player Styles */
        .radio-player {
            padding: 0 0 15px 0;
            z-index: 1000;
        }

        .radio-player-card {
            background: linear-gradient(135deg, #e63946 0%, #c1121f 100%);
            border-radius: 50px;
            padding: 8px 20px;
            box-shadow: 0 -5px 30px rgba(230, 57, 70, 0.4);
        }

        .radio-icon {
            position: relative;
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .radio-icon i {
            font-size: 24px;
            color: white;
        }

        .live-dot {
            position: absolute;
            top: 0;
            right: 0;
            width: 12px;
            height: 12px;
            background: #00ff00;
            border-radius: 50%;
            border: 2px solid white;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            width: 60px;
            height: 60px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(37, 211, 102, 0.6);
            background: #20bd5a;
        }
        
        .whatsapp-float svg {
            width: 35px;
            height: 35px;
            fill: white;
        }
        
        .whatsapp-float .tooltip-text {
            position: absolute;
            bottom: 70px;
            right: 0;
            background: #333;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .whatsapp-float:hover .tooltip-text {
            opacity: 1;
            visibility: visible;
        }
        
        @if(!$isAdmin && $radioEstado === 'on')
        .whatsapp-float {
            bottom: 90px;
        }
        @endif

        #radioAudio {
            height: 35px;
            border-radius: 20px;
            max-width: 250px;
        }

        #radioAudio::-webkit-media-controls-panel {
            background: rgba(255,255,255,0.9);
        }

        [data-bs-theme="dark"] #radioAudio::-webkit-media-controls-panel {
            background: rgba(50,50,50,0.9);
        }

        @yield('styles')
    </style>
</head>
<body>
    @if($isAdmin)
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.noticias.index') }}">
                <i class="bi bi-gear me-2"></i>Panel de Administración
            </a>
            <div class="collapse navbar-collapse" id="navbarNavAdmin">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.noticias.index') }}">
                            <i class="bi bi-newspaper me-1"></i>Noticias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.anuncios.index') }}">
                            <i class="bi bi-megaphone me-1"></i>Anuncios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.settings.index') }}">
                            <i class="bi bi-broadcast me-1"></i>Radio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.horarios.index') }}">
                            <i class="bi bi-calendar-week me-1"></i>Programación
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.verso-del-dia.index') }}">
                            <i class="bi bi-book me-1"></i>Verso del Día
                        </a>
                    </li>
                </ul>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
                    <i class="bi bi-sun-fill fs-5"></i>
                    <i class="bi bi-moon-fill fs-5"></i>
                </button>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </button>
                </form>
                <a href="/" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-house me-1"></i>Ver Sitio
                </a>
            </div>
        </div>
    </nav>
    @else
    @if($anunciosHeader->isNotEmpty())
    <div class="container py-2">
        @foreach($anunciosHeader as $anuncio)
            @php
                $sizeMap = ['small' => '60px', 'medium' => '80px', 'large' => '100px'];
                $maxHeight = $sizeMap[$anuncio->tamano] ?? '80px';
                $bgColor = $anuncio->color_fondo ?: '#17a2b8';
                $textColor = $anuncio->color_texto ?: '#ffffff';
                $borderColor = $anuncio->color_borde ?: '#17a2b8';
                $btnColor = $anuncio->color_boton ?: '#ffffff';
                $btnText = $anuncio->texto_boton ?: 'Ver más';

                $style = "background-color: {$bgColor}; color: {$textColor}; border: 2px solid {$borderColor};";
                $btnStyle = "background-color: {$btnColor}; color: {$bgColor};";

                if ($anuncio->estilo === 'moderno') {
                    $style .= 'border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);';
                } elseif ($anuncio->estilo === 'minimalista') {
                    $style .= 'border: none; background: transparent;';
                    $btnStyle = "color: {$btnColor}; text-decoration: underline; background: transparent;";
                } elseif ($anuncio->estilo === 'gradiente') {
                    $style .= 'background: linear-gradient(135deg, ' . $bgColor . ' 0%, ' . $borderColor . ' 100%);';
                }

                $imgStyle = "max-height: {$maxHeight}; object-fit: cover; border-radius: 8px;";
            @endphp

            <a href="{{ $anuncio->enlace ?: '#' }}" target="{{ $anuncio->enlace ? '_blank' : '_self' }}" class="text-decoration-none d-block mb-2">
                @if($anuncio->tipo === 'banner' && $anuncio->imagen)
                    <img src="{{ asset('storage/' . $anuncio->imagen) }}" alt="{{ $anuncio->titulo }}" class="img-fluid w-100" style="{{ $imgStyle }}">
                @else
                    <div style="{{ $style }}" class="p-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $anuncio->titulo }}</strong>
                                @if($anuncio->contenido)
                                    <span class="text-opacity-75"> - {{ $anuncio->contenido }}</span>
                                @endif
                            </div>
                            @if($anuncio->enlace)
                            <span style="{{ $btnStyle }}" class="badge">{{ $btnText }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </a>
        @endforeach
    </div>
    @endif

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                @if($radioLogo)
                    <img src="{{ asset('storage/' . $radioLogo) }}" 
                         alt="{{ $radioNombre }}" 
                         style="max-height: 40px;"
                         class="me-2">
                @else
                    <i class="bi bi-broadcast me-2 fs-4"></i>
                @endif
                <div class="d-flex flex-column">
                    <span>{{ $radioNombre }}</span>
                    @if($radioSlogan)
                    <small class="text-white-50" style="font-size: 0.65rem; line-height: 1;">{{ $radioSlogan }}</small>
                    @endif
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="/">
                            <i class="bi bi-newspaper me-1"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('verso-del-dia') }}">
                            <i class="bi bi-book me-1"></i>Verso del Día
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('programacion') }}">
                            <i class="bi bi-calendar-week me-1"></i>Programación
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.noticias.index') }}">
                            <i class="bi bi-gear me-1"></i>Admin
                        </a>
                    </li>
                    <li class="nav-item ms-2">
                        <button class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
                            <i class="bi bi-sun-fill fs-5"></i>
                            <i class="bi bi-moon-fill fs-5"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endif

    @if(!$isAdmin && $radioEstado === 'on' && $radioLink)
    <div class="radio-player" style="margin-top: 5px; padding-bottom: 0px; margin-bottom: 5px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="radio-player-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="radio-icon me-3">
                                    @if($radioLogo)
                                        <img src="{{ asset('storage/' . $radioLogo) }}" 
                                             alt="{{ $radioNombre }}"
                                             style="max-height: 35px; max-width: 35px; object-fit: contain;">
                                    @else
                                        <i class="bi bi-broadcast"></i>
                                    @endif
                                    <span class="live-dot"></span>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white fw-bold" id="radioTitle">{{ $radioNombre }}</h6>
                                    <small class="text-white-50" id="radioStatus">En Vivo</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <audio id="radioAudio">
                                    <source src="{{ $radioLink }}" type="audio/mpeg">
                                </audio>
                                <button class="btn btn-sm rounded-circle" onclick="toggleRadio()" style="width: 45px; height: 45px; background: #dc3545; border: none;">
                                    <i class="bi bi-play-fill text-white fs-5" id="radioBtnIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <main style="margin-bottom: 0;">
        @yield('content')
    </main>

    @if(!$isAdmin)
    <footer class="footer" style="margin-bottom: 0; padding-bottom: 0;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5 class="mb-3 d-flex align-items-center">
                        @if($radioLogo)
                            <img src="{{ asset('storage/' . $radioLogo) }}" 
                                 alt="{{ $radioNombre }}" 
                                 style="max-height: 30px;"
                                 class="me-2">
                        @else
                            <i class="bi bi-broadcast me-2"></i>
                        @endif
                        {{ $radioNombre }}
                    </h5>
                    <p class="text-white-50 mb-0">{{ $radioSlogan ?: 'Tu fuente de información las 24 horas del día.' }}</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <h6 class="mb-3">Categorías</h6>
                    <ul class="list-unstyled mb-0 categorias-footer">
                        <li><a href="/" class="{{ !$categoria ? 'text-warning' : '' }}">Todas</a></li>
                        <li><a href="/?cat=Iglesia">⛪ Iglesia</a></li>
                        <li><a href="/?cat=Predicas">🗣️ Predicas</a></li>
                        <li><a href="/?cat=Musica Cristiana">🎵 Música Cristiana</a></li>
                        <li><a href="/?cat=Devocional">📖 Devocional</a></li>
                        <li><a href="/?cat=Eventos">📅 Eventos</a></li>
                        <li><a href="/?cat=Misiones">🌍 Misiones</a></li>
                        <li><a href="/?cat=Ministerio">✝️ Ministerio</a></li>
                        <li><a href="/?cat=Niños">👧 Niños</a></li>
                        <li><a href="/?cat=Jovenes">🎸 Jóvenes</a></li>
                        <li><a href="/?cat=Mujeres">👩 Mujeres</a></li>
                        <li><a href="/?cat=Familia">👨‍👩‍👧 Familia</a></li>
                        <li><a href="/?cat=Salud">💊 Salud</a></li>
                        <li><a href="/?cat=Educacion">🎓 Educación</a></li>
                        <li><a href="/?cat=Nacional">🏠 Nacional</a></li>
                        <li><a href="/?cat=Internacional">🌍 Internacional</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="mb-3">Síguenos</h6>
                    <div class="d-flex gap-3 flex-wrap">
                        @if($facebook)<a href="{{ $facebook }}" target="_blank" class="fs-5"><i class="bi bi-facebook"></i></a>@endif
                        @if($twitter)<a href="{{ $twitter }}" target="_blank" class="fs-5"><i class="bi bi-twitter-x"></i></a>@endif
                        @if($instagram)<a href="{{ $instagram }}" target="_blank" class="fs-5"><i class="bi bi-instagram"></i></a>@endif
                        @if($youtube)<a href="{{ $youtube }}" target="_blank" class="fs-5"><i class="bi bi-youtube"></i></a>@endif
                        @if($whatsapp)<a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="fs-5"><i class="bi bi-whatsapp"></i></a>@endif
                        @if($tiktok)<a href="{{ $tiktok }}" target="_blank" class="fs-5"><i class="bi bi-tiktok"></i></a>@endif
                    </div>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <p class="text-center text-white-50 mb-0">
                &copy; {{ date('Y') }} {{ $radioNombre }}. Desarrollado por EDA.
            </p>
        </div>
    </footer>
    @endif

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                language: 'es',
                placeholder: 'Seleccionar...',
                allowClear: true
            });
        });
    </script>
    
    <script>
        function toggleRadio() {
            const audio = document.getElementById('radioAudio');
            const icon = document.getElementById('radioBtnIcon');
            if (audio.paused) {
                audio.play();
                icon.className = 'bi bi-pause-fill';
                updateNowPlaying();
            } else {
                audio.pause();
                icon.className = 'bi bi-play-fill';
                resetRadioDisplay();
            }
        }

        // Now Playing API
        const apiUrl = "{{ $radioApiUrl }}";
        const defaultTitle = "{{ $radioNombre }}";
        const defaultStatus = "En Vivo";
        
        function updateNowPlaying() {
            const audio = document.getElementById('radioAudio');
            if (!audio || audio.paused) return;
            
            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    const titleEl = document.getElementById('radioTitle');
                    const statusEl = document.getElementById('radioStatus');
                    if (titleEl && data.title) {
                        titleEl.textContent = data.title;
                    }
                    if (statusEl) {
                        statusEl.textContent = data.djusername ? '🎙️ ' + data.djusername : 'En Vivo';
                    }
                })
                .catch(err => console.log('API Error:', err));
        }
        
        function resetRadioDisplay() {
            const titleEl = document.getElementById('radioTitle');
            const statusEl = document.getElementById('radioStatus');
            if (titleEl) titleEl.textContent = defaultTitle;
            if (statusEl) statusEl.textContent = defaultStatus;
        }

        // Update now playing when audio is playing
        @if(!$isAdmin && $radioEstado === 'on')
        setInterval(updateNowPlaying, 10000);
        @endif

        // Theme toggle functionality
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            updateQuillTheme(newTheme);
        }

        function updateQuillTheme(theme) {
            const toolbar = document.querySelector('.ql-toolbar');
            const editor = document.querySelector('.ql-editor');
            
            if (theme === 'dark') {
                if (toolbar) {
                    toolbar.style.backgroundColor = '#0d1b2a';
                    toolbar.style.borderColor = '#495057';
                }
                document.querySelectorAll('.ql-stroke').forEach(el => el.style.stroke = '#adb5bd');
                document.querySelectorAll('.ql-fill').forEach(el => el.style.fill = '#adb5bd');
            } else {
                if (toolbar) {
                    toolbar.style.backgroundColor = '';
                    toolbar.style.borderColor = '';
                }
                document.querySelectorAll('.ql-stroke').forEach(el => el.style.stroke = '');
                document.querySelectorAll('.ql-fill').forEach(el => el.style.fill = '');
            }
        }

        // Load saved theme on page load
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme || (prefersDark ? 'dark' : 'light');
            
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();

        // Update Quill when editor is initialized
        window.addEventListener('DOMContentLoaded', function() {
            if (typeof quill !== 'undefined') {
                const theme = document.documentElement.getAttribute('data-bs-theme');
                setTimeout(() => updateQuillTheme(theme), 100);
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
