@extends('Alumno')

@section('title', 'Perfil del alumno')
@section('page-title', 'Perfil del alumno')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/perfil_Alu.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/perfil_Alu.js') }}" defer></script>
@endpush

@section('content')

@php
$usuario = Auth::user();

$nombres = preg_split('/\s+/', trim($usuario->name));

$iniciales = strtoupper(
substr($nombres[0] ?? '', 0, 1) .
substr($nombres[1] ?? '', 0, 1)
);
@endphp

<section class="profile-card-container" style="position: relative;">

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- MENSAJES DE ERROR --}}
    @if($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
    @endif

    {{-- ENCABEZADO DEL PERFIL --}}
    <div class="profile-card-header">

        <div
            class="profile-avatar-box"
            id="avatarPreviewContainer"
            style="background: #2563eb; overflow: hidden; padding: 0;">

            @if($usuario->avatar)

            <img
                id="avatarPreview"
                src="{{ asset('storage/' . $usuario->avatar) }}"
                alt="Fotografía de perfil"
                style="width: 100%; height: 100%; object-fit: cover;">

            @else

            <span id="avatarIniciales">
                {{ $iniciales }}
            </span>

            @endif

        </div>

        <div class="profile-header-info">

            <h1>{{ $usuario->name }}</h1>

            <p class="profile-matricula">
                Matrícula Pendiente
            </p>

            <div class="profile-header-badges">

                <span class="header-badge">
                    {{ $usuario->semester }}° Semestre
                </span>

                <span class="header-badge">
                    Activo
                </span>

            </div>

        </div>

    </div>


    {{-- CUERPO DEL PERFIL --}}
    <div class="profile-card-body">

        {{-- NOMBRE COMPLETO --}}
        <div class="info-row">

            <span class="info-label">
                Nombre completo
            </span>

            <span class="info-value">
                {{ $usuario->name }}
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- MATRÍCULA --}}
        <div class="info-row">

            <span class="info-label">
                Matrícula
            </span>

            <span class="info-value">
                Pendiente de asignar
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- INSTITUCIÓN --}}
        <div class="info-row">

            <span class="info-label">
                Institución
            </span>

            <span class="info-value">
                {{ $usuario->school->name ?? 'Institución no asignada' }}
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- CARRERA --}}
        <div class="info-row">

            <span class="info-label">
                Carrera
            </span>

            <span class="info-value">
                {{ $usuario->career->name ?? 'Sin carrera' }}
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- SEMESTRE --}}
        <div class="info-row">

            <span class="info-label">
                Semestre actual
            </span>

            <span class="info-value">
                {{ $usuario->semester }}° Semestre
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- CORREO --}}
        <div class="info-row">

            <span class="info-label">
                Correo institucional
            </span>

            <span class="info-value">
                {{ $usuario->email }}
            </span>

            <span class="readonly-tag">
                Solo lectura
            </span>

        </div>


        {{-- ACTUALIZAR FOTOGRAFÍA --}}

        {{-- ACTUALIZAR FOTOGRAFÍA --}}
        <div class="avatar-upload-section">

            <div class="avatar-upload-heading">
                <div>
                    <h3>Fotografía de perfil</h3>
                    <p>Personaliza tu cuenta con una fotografía.</p>
                </div>
            </div>

            <form
                action="{{ route('perfil.avatar') }}"
                method="POST"
                enctype="multipart/form-data"
                id="avatarUploadForm">

                @csrf

                <div class="avatar-upload-content">

                    <div class="avatar-upload-preview">
                        <div class="avatar-preview-circle" id="avatarPreviewContainer">

                            @if($usuario->avatar)
                            <img
                                id="avatarPreview"
                                src="{{ asset('storage/' . $usuario->avatar) }}"
                                alt="Fotografía de perfil">
                            @else
                            <span id="avatarIniciales">{{ $iniciales }}</span>
                            @endif

                        </div>
                    </div>

                    <div class="avatar-upload-controls">

                        <input
                            type="file"
                            id="subirImagenInput"
                            name="avatar"
                            accept="image/jpeg,image/png,image/webp"
                            hidden>

                        <label for="subirImagenInput" class="btn-select-image">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            Elegir fotografía
                        </label>

                        <span id="avatarFileName" class="avatar-file-name">
                            Ninguna imagen seleccionada
                        </span>

                        <p class="avatar-upload-hint">
                            JPG, PNG o WEBP. Máximo 2 MB.
                        </p>

                        <button
                            type="submit"
                            id="btnGuardarAvatar"
                            class="btn-save-image">
                            Guardar fotografía
                        </button>

                    </div>

                </div>

            </form>
        </div>


</section>


{{-- ESTILOS DE NOTIFICACIONES --}}
<style>
    .alert-success,
    .alert-error {
        width: 100%;
        box-sizing: border-box;
        padding: 14px 18px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-weight: 600;
        text-align: center;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
</style>


{{-- VISTA PREVIA DE LA FOTOGRAFÍA --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const input = document.getElementById('subirImagenInput');
        const avatarContainer = document.getElementById('avatarPreviewContainer');

        if (!input || !avatarContainer) {
            return;
        }

        input.addEventListener('change', function(event) {

            const archivo = event.target.files[0];

            if (!archivo) {
                return;
            }

            if (!archivo.type.startsWith('image/')) {
                alert('Selecciona un archivo de imagen válido.');
                input.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {

                let imagen = document.getElementById('avatarPreview');

                if (!imagen) {

                    avatarContainer.innerHTML = '';

                    imagen = document.createElement('img');

                    imagen.id = 'avatarPreview';
                    imagen.alt = 'Vista previa de fotografía';

                    imagen.style.width = '100%';
                    imagen.style.height = '100%';
                    imagen.style.objectFit = 'cover';

                    avatarContainer.appendChild(imagen);
                }

                imagen.src = e.target.result;

            };

            reader.readAsDataURL(archivo);

        });

    });
</script>

@endsection