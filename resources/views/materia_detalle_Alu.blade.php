@extends('Alumno')

@section('title', $materia->name)
@section('page-title', 'Detalle de materia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/materia_detalle_Alu.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/materia_detalle_Alu.js') }}" defer></script>
@endpush

@section('content')

@if(session('mensaje'))
    <div style="background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
        {{ session('mensaje') }}
    </div>
@endif

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
        {{ $errors->first() }}
    </div>
@endif

    <!-- Botón Volver y Título -->
    <div class="course-header">
        <a href="{{ url('/alumno/materias') }}" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Volver a materias
        </a>

        <div class="course-title-box">
            <div class="course-icon text-blue">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <div>
                <h1>{{ $materia->name }}</h1>
                <p>{{ $materia->description ?? 'Sin descripción disponible.' }}</p>
            </div>
        </div>
    </div>

    <!-- Menú de Pestañas (Tabs) -->
    <div class="tabs-container">
        <button class="tab-btn active" data-tab="materiales">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
            Materiales de DOMI
        </button>
        <button class="tab-btn" data-tab="archivos">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Mis archivos
        </button>
        <button class="tab-btn" data-tab="cuestionarios">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Cuestionarios
        </button>
    </div>

    <!-- Contenido de las Pestañas -->
    <div class="tab-content-area">

        <!-- TAB 1: Materiales de DOMI -->
        <div id="materiales" class="tab-pane active">
            
            @forelse($materia->units as $unidad)
                <div class="accordion-item {{ $loop->first ? '' : 'collapsed' }}">
                    <button class="accordion-header">
                        <span class="unit-title">{{ $unidad->name }}</span>
                        <span class="unit-meta">{{ $unidad->topics->count() }} temas <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg></span>
                    </button>
                    <div class="accordion-body" @if(!$loop->first) style="display: none;" @endif>
                        
                        @foreach($unidad->topics as $tema)
                            <div class="document-item">
                                <div class="doc-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                </div>
                                <div class="doc-info">
                                    <h4>{{ $tema->name }}</h4>
                                    <p>Contenido de la lección y material de apoyo</p>
                                    <div class="doc-tags">
                                        <span class="tag-type pdf">Tema</span>
                                    </div>
                                </div>
                                <a href="#" class="btn-download js-open-chat" data-topic-id="{{ $tema->id }}" data-topic-name="{{ $tema->name }}">Ver</a>
                            </div>
                        @endforeach

                    </div>
                </div>
            @empty
                <p>No hay unidades registradas para esta materia.</p>
            @endforelse

        </div>


        <!-- TAB 2: Mis archivos (DISEÑO MEJORADO) -->
        <div id="archivos" class="tab-pane">
            
            <!-- Zona de carga (Dropzone) -->
            <div style="border: 2px dashed #cbd5e1; border-radius: 16px; padding: 40px 20px; text-align: center; background: #f8fafc; margin-bottom: 30px; transition: all 0.3s ease;">
                
                <form action="{{ url('/alumno/materia/' . $materia->id . '/archivo') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div style="width: 64px; height: 64px; background: #e0f2fe; color: #2563eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </div>
                    <h3 style="margin: 0 0 5px 0; color: #1e293b; font-size: 1.1rem;">Sube tus apuntes o tareas</h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">Formatos permitidos: PDF, DOCX, PPTX, TXT (Máx 10MB)</p>
                    
                    <!-- Input oculto -->
                    <input type="file" name="archivo" id="fileInput" required style="display: none;">
                    
                    <!-- Botones -->
                    <div style="display: flex; justify-content: center; gap: 10px;">
                        <label for="fileInput" style="background: #e2e8f0; color: #475569; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-block;">
                            Seleccionar archivo
                        </label>
                        <button type="submit" style="background: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer;">
                            Subir Archivo
                        </button>
                    </div>
                    <!-- Nombre del archivo seleccionado -->
                    <p id="fileNameDisplay" style="margin-top: 15px; font-size: 0.9rem; color: #16a34a; font-weight: 600; display: none;"></p>
                </form>
            </div>

            <!-- Lista de archivos subidos -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 20px;">
                <h3 style="margin: 0; font-size: 1.2rem; color: #1e293b;">Tus archivos subidos</h3>
                <span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 700;">
                    {{ Auth::user()->files()->where('subject_id', $materia->id)->count() }} archivos
                </span>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 15px;">
                @forelse(Auth::user()->files()->where('subject_id', $materia->id)->get() as $file)
                    @php
                        $ext = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                        $color = '#2563eb'; // Azul por defecto
                        $icono = 'file';
                        if($ext == 'pdf') { $color = '#ef4444'; $icono = 'file-text'; } // Rojo
                        if(in_array($ext, ['doc', 'docx'])) { $color = '#2563eb'; $icono = 'file-text'; } // Azul
                        if(in_array($ext, ['ppt', 'pptx'])) { $color = '#f97316'; $icono = 'file-text'; } // Naranja
                        if(in_array($ext, ['jpg', 'png', 'jpeg'])) { $color = '#10b981'; $icono = 'image'; } // Verde
                    @endphp
                    <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 15px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.2s ease;">
                        
                        <!-- Ícono del archivo -->
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: {{ $color }}15; color: {{ $color }}; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                @if($icono == 'image')
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                                @else
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                                @endif
                            </svg>
                        </div>

                        <!-- Info del archivo -->
                        <div style="flex: 1; min-width: 0;">
                            <h4 style="margin: 0 0 4px 0; font-size: 0.95rem; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $file->file_name }}">
                                {{ $file->file_name }}
                            </h4>
                            <p style="margin: 0; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 600;">{{ $ext }}</p>
                        </div>

                        <!-- Acciones: Ver (ojito) y Eliminar -->
                        <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                            <a href="{{ route('alumno.archivo.ver', $file->id) }}" target="_blank" rel="noopener noreferrer" title="Ver archivo" style="width: 36px; height: 36px; border-radius: 50%; background: #f1f5f9; color: #475569; display: flex; align-items: center; justify-content: center; transition: background 0.2s;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>

                            <form action="{{ route('alumno.archivo.eliminar', $file->id) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este archivo?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Eliminar archivo" style="width: 36px; height: 36px; border-radius: 50%; background: #fee2e2; color: #dc2626; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="margin-bottom: 10px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <p style="color: #64748b; margin: 0;">Aún no has subido archivos. ¡Sube tu primer apunte!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TAB 3: Cuestionarios -->
        <div id="cuestionarios" class="tab-pane">
            <div class="quiz-list">
                
                @foreach($materia->units as $unidad)
                    @foreach($unidad->topics as $tema)
                        @php
                            $miProgreso = $progreso->where('topic_id', $tema->id)->first();
                            $estado = $miProgreso ? $miProgreso->status : 'locked';
                        @endphp

                        <div class="quiz-item {{ $estado === 'locked' ? 'opacity-50' : '' }}">
                            <div class="quiz-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="{{ $estado === 'locked' ? '#94a3b8' : '#2563eb' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </div>
                            <div class="quiz-info">
                                <div class="quiz-title-row">
                                    <h4>{{ $tema->name }}</h4>
                                    @if($estado === 'completed')
                                        <span class="badge-level" style="background: #dcfce7; color: #166534;">Completado</span>
                                    @elseif($estado === 'unlocked')
                                        <span class="badge-level basic">Disponible</span>
                                    @else
                                        <span class="badge-level" style="background: #f1f5f9; color: #64748b;">Bloqueado</span>
                                    @endif
                                </div>
                                <p>Cuestionario de 5 preguntas generado con IA</p>
                            </div>
                            
                            @if($estado === 'locked')
                                <button class="btn-secondary quiz-btn" disabled>&gt; Bloqueado</button>
                            @else
                                <button type="button" class="btn-primary-blue quiz-btn js-open-quiz"
                                        data-topic-id="{{ $tema->id }}" data-topic-name="{{ $tema->name }}"
                                        @if($estado === 'completed') style="background: #10b981;" @endif>
                                    &gt; {{ $estado === 'completed' ? 'Repetir' : 'Comenzar' }}
                                </button>
                            @endif
                        </div>
                    @endforeach
                @endforeach

            </div>
        </div>

    </div>

    <!-- Script para mostrar el nombre del archivo seleccionado -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const fileNameDisplay = document.getElementById('fileNameDisplay');

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        fileNameDisplay.textContent = 'Archivo seleccionado: ' + this.files[0].name;
                        fileNameDisplay.style.display = 'block';
                    } else {
                        fileNameDisplay.style.display = 'none';
                    }
                });
            }
        });
    </script>
@include('partials.topic_ai_modal')
@endsection