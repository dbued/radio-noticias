@extends('layouts.main')

@section('title', 'Horario de Programación - Radio Noticiero')

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white mb-2">
                    <i class="bi bi-calendar-week me-3"></i>Horario de Programación
                </h1>
                <p class="lead text-white-50 mb-0">Conoce nuestros programas y transmisões</p>
            </div>
            <div class="col-lg-4 text-lg-end d-none d-lg-block">
                <i class="bi bi-broadcast display-1 text-white opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    @php
    $hayHorarios = false;
    foreach ($horariosPorDia as $horarios) {
        if ($horarios->isNotEmpty()) {
            $hayHorarios = true;
            break;
        }
    }
    @endphp

    @if(!$hayHorarios)
        <div class="text-center py-5">
            <i class="bi bi-calendar-week display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">No hay horarios publicados</h3>
            <p class="text-muted">Pronto publicaremos nuestra programación.</p>
        </div>
    @else
        @foreach($horariosPorDia as $diaNum => $horarios)
            @if($horarios->isNotEmpty())
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-day me-2"></i>{{ $diasSemana[$diaNum] }}
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Hora</th>
                                        <th>Programa</th>
                                        <th>Presentador</th>
                                        <th>Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($horarios as $horario)
                                        <tr>
                                            <td class="px-4">
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($horario->hora_fin)->format('H:i') }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ $horario->programa }}</div>
                                            </td>
                                            <td>
                                                @if($horario->presentador)
                                                    <span class="badge bg-info text-dark">
                                                        <i class="bi bi-person me-1"></i>
                                                        {{ $horario->presentador }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $horario->descripcion ?: '-' }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
</div>
@endsection