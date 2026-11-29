@extends('Alumno')

@section('title', 'Recompensas')
@section('page-title', 'Recompensas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/recompensas_Alu.css') }}">
@endpush

@section('content')

    @php
        $user = Auth::user();
        $puntosActuales = $user->points ?? 0;
        $aprobados = $user->attempts()->where('passed', true)->count();
        $altaCalificacion = $user->attempts()->where('passed', true)->where('score', '>=', 80)->count();
        $canjeadasIds = $user->rewards()->pluck('rewards.id')->toArray();

        $proximaRecompensa = $recompensas->sortBy('cost_points')->first(function ($r) use ($puntosActuales) {
            return $r->cost_points > $puntosActuales;
        }) ?? $recompensas->sortBy('cost_points')->first();
    @endphp

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Banner principal -->
    <section class="rewards-banner">
        <div class="rewards-banner-text">
            <h1>
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="6"/>
                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
                ¡Tu esfuerzo tiene recompensa!
            </h1>
            <p>Aprueba tus exámenes para acumular puntos y canjéalos por recompensas de tu escuela.</p>

            <div class="rewards-badges">
                <span class="rewards-badge">{{ $puntosActuales }} puntos disponibles</span>
                <span class="rewards-badge">{{ $aprobados }} cuestionarios completados</span>
                <span class="rewards-badge">{{ $altaCalificacion }} con puntaje ≥80%</span>
            </div>
        </div>

        <div class="rewards-watermark">
            <svg width="110" height="110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6"/>
                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
        </div>
    </section>

    <!-- Progreso hacia la próxima recompensa -->
    @if($proximaRecompensa)
        @php
            $costoObjetivo = max(1, (int) $proximaRecompensa->cost_points);
            $porcentajeProgreso = min(100, round(($puntosActuales / $costoObjetivo) * 100));
            $faltantes = max(0, $costoObjetivo - $puntosActuales);
        @endphp
        <section class="next-reward-card">
            <h3>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="6"/>
                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
                Progreso hacia tu próxima recompensa
            </h3>

            <p class="next-reward-text">
                @if($faltantes > 0)
                    <strong>{{ $proximaRecompensa->name }}</strong>: te faltan <strong>{{ $faltantes }} puntos</strong> para canjearla.
                @else
                    ¡Ya tienes los puntos necesarios para canjear <strong>{{ $proximaRecompensa->name }}</strong>!
                @endif
            </p>

            <div class="reward-progress-bg">
                <div class="reward-progress-fill" style="width: {{ $porcentajeProgreso }}%;"></div>
            </div>

            <div class="reward-progress-labels">
                <span>{{ $puntosActuales }} / {{ $costoObjetivo }} pts</span>
                <strong>{{ $porcentajeProgreso }}%</strong>
            </div>
        </section>
    @endif

    <!-- Cuadrícula de recompensas de la escuela -->
    <section class="rewards-grid">
        @forelse($recompensas as $recompensa)
            @php
                $puedeCanjear = $puntosActuales >= $recompensa->cost_points && $recompensa->stock > 0;
                $yaCanjeada = in_array($recompensa->id, $canjeadasIds);
            @endphp

            <article class="reward-card">
                <div class="reward-card-top">
                    <div class="reward-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 12 20 22 4 22 4 12"/>
                            <rect x="2" y="7" width="20" height="5"/>
                            <line x1="12" y1="22" x2="12" y2="7"/>
                            <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/>
                            <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                        </svg>
                    </div>
                    <div class="reward-info">
                        <div class="reward-title-row">
                            <h4>{{ $recompensa->name }}</h4>
                            @if($puedeCanjear)
                                <span class="reward-status unlocked" style="background: #dcfce7; color: #15803d;">Disponible</span>
                            @elseif($yaCanjeada)
                                <span class="reward-status unlocked" style="background: #dbeafe; color: #1d4ed8;">Canjeada</span>
                            @else
                                <span class="reward-status locked">Bloqueado</span>
                            @endif
                        </div>
                        <p>{{ $recompensa->description ?? 'Recompensa disponible para alumnos de tu escuela.' }}</p>
                    </div>
                </div>

                <div class="reward-value">
                    <span class="value-big text-orange">{{ $recompensa->cost_points }} pts</span>
                    <span class="value-small">Stock: {{ $recompensa->stock }}</span>
                </div>

                <p class="reward-meta">
                    <strong>Requisito:</strong> Contar con al menos {{ $recompensa->cost_points }} puntos acumulados
                </p>

                @if($puedeCanjear)
                    <form action="{{ url('/alumno/recompensas/canjear/' . $recompensa->id) }}" method="POST" onsubmit="return confirm('¿Deseas canjear {{ addslashes($recompensa->name) }} por {{ $recompensa->cost_points }} puntos?');">
                        @csrf
                        <button type="submit" class="reward-btn unlocked" style="background: #2563eb; width: 100%; cursor: pointer;">
                            Canjear recompensa
                        </button>
                    </form>
                @else
                    <button type="button" class="reward-btn" disabled>
                        @if($recompensa->stock <= 0)
                            Recompensa agotada
                        @else
                            Te faltan {{ $recompensa->cost_points - $puntosActuales }} puntos
                        @endif
                    </button>
                @endif
            </article>
        @empty
            <div class="reward-card" style="grid-column: 1 / -1; text-align: center; padding: 32px;">
                <p style="margin: 0; color: #64748b;">
                    Por el momento no hay recompensas activas en tu escuela.
                </p>
            </div>
        @endforelse
    </section>

@endsection