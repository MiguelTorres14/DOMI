<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Models\User;
use App\Models\Subject;
use App\Models\Unit;
use App\Models\Topic;
use App\Models\TopicProgress;
use App\Models\Attempt;
use App\Models\Reward;
use App\Models\School;
use App\Models\Career;
use App\Models\StudentFile;
use App\Http\Controllers\TopicAiController;

use Carbon\Carbon;

// ==========================================
// 1. RUTA PRINCIPAL
// ==========================================

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// 2. LOGIN
// ==========================================

Route::get('/login', function () {

    if (Auth::check() && Auth::user()->hasVerifiedEmail()) {

        return Auth::user()->role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/alumno/inicio');
    }

    return view('login');

})->name('login');


Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended('/alumno/inicio');
    }

    return back()->withErrors([
        'email' => 'El correo o la contraseña son incorrectos.',
    ])->onlyInput('email');

});


// ==========================================
// 3. REGISTRO
// ==========================================

Route::get('/register', function () {

    if (Auth::check() && Auth::user()->hasVerifiedEmail()) {
        return redirect('/alumno/inicio');
    }

    $schools = School::all();
    $careers = Career::all();

    return view('register', compact('schools', 'careers'));

})->name('register');


Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:5', 'confirmed'],
        'school_id' => ['required', 'exists:schools,id'],
        'career_id' => ['required', 'exists:careers,id'],
        'semester' => ['required', 'integer', 'min:1', 'max:12'],
    ]);

    $semestersPassed = $request->semester - 1;
    $monthsToSubtract = $semestersPassed * 6;

    $enrollmentDate = Carbon::now()->subMonths($monthsToSubtract);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'student',
        'school_id' => $request->school_id,
        'career_id' => $request->career_id,
        'semester' => $request->semester,
        'enrollment_date' => $enrollmentDate,
        'points' => 100,
        'hearts' => 5,
        'streak' => 1
    ]);

    Auth::login($user);

    event(new Registered($user));

    return redirect('/alumno/inicio')
        ->with('success', '¡Bienvenido a DOMI! Revisa tu correo para verificar tu cuenta.');

});


// ==========================================
// CARRERAS SEGÚN ESCUELA (AJAX)
// ==========================================

Route::get('/api/careers/{school_id}', function ($school_id) {

    $careers = Career::where('school_id', $school_id)->get();

    return response()->json($careers);

});


// ==========================================
// 4. VERIFICACIÓN DE CORREO
// ==========================================

Route::get('/email/verify', function () {

    return view('auth.verify-email');

})->middleware('auth')->name('verification.notice');


Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {

    $request->fulfill();

    return redirect('/alumno/inicio')
        ->with('success', '¡Correo verificado exitosamente!');

})->middleware(['auth', 'signed'])->name('verification.verify');


Route::post('/email/verification-notification', function (Request $request) {

    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', '¡Enlace de verificación enviado de nuevo!');

})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


// ==========================================
// 5. CERRAR SESIÓN
// ==========================================

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');

})->name('logout');


// ==========================================
// 6. RUTAS PROTEGIDAS DE ALUMNOS
// ==========================================

Route::middleware(['auth', 'verified'])->group(function () {

    // INICIO
    Route::get('/alumno/inicio', function () {
        return view('inicio_Alu');
    });


    // ======================================
    // PERFIL DEL ALUMNO
    // ======================================

    Route::get('/alumno/perfil', function () {
        return view('perfil_Alu');
    })->name('perfil.alumno');


    // ======================================
    // SUBIR O ACTUALIZAR FOTO DE PERFIL
    // ======================================

    Route::post('/alumno/perfil/avatar', function (Request $request) {

        // Validar imagen
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'avatar.required' => 'Debes seleccionar una imagen.',
            'avatar.image' => 'El archivo debe ser una imagen.',
            'avatar.mimes' => 'Solo se permiten JPG, JPEG, PNG y WEBP.',
            'avatar.max' => 'La imagen no puede superar los 2 MB.',
        ]);

        $user = Auth::user();

        // Guardar nueva imagen
        $path = $request->file('avatar')->store('avatars', 'public');

        if (!$path) {
            return back()->withErrors([
                'avatar' => 'No fue posible guardar la imagen.'
            ]);
        }

        // Guardar ruta en la base de datos
        $avatarAnterior = $user->avatar;

        $user->avatar = $path;
        $user->save();

        // Eliminar imagen anterior si existe
        if ($avatarAnterior && $avatarAnterior !== $path) {
            Storage::disk('public')->delete($avatarAnterior);
        }

        return back()->with(
            'success',
            '¡Tu fotografía de perfil se actualizó correctamente!'
        );

    })->name('perfil.avatar');


    // ======================================
    // MATERIAS
    // ======================================

    Route::get('/alumno/materias', function () {

        $user = Auth::user();

        if (!$user->career_id) {
            return back()->with('error', 'No tienes una carrera asignada. Contacta al administrador.');
        }

        $materias = $user->career->subjects()
            ->wherePivot('semester', '<=', $user->semester)
            ->orderBy('pivot_semester', 'desc')
            ->get();

        return view('materias_Alu', compact('materias'));

    });


    // ======================================
    // DETALLE DE MATERIA
    // ======================================

    Route::get('/alumno/materia/detalle/{id}', function ($id) {

        $materia = Subject::whereHas('careers', function ($q) {
            $q->where('career_id', Auth::user()->career_id);
        })->with('units.topics.questions')->findOrFail($id);

        $user = Auth::user();

        $temasDeLaMateria = collect();

        foreach ($materia->units as $unidad) {
            $temasDeLaMateria = $temasDeLaMateria->merge($unidad->topics);
        }

        $tieneProgreso = TopicProgress::where('user_id', $user->id)
            ->whereIn('topic_id', $temasDeLaMateria->pluck('id'))
            ->exists();

        if (!$tieneProgreso) {

            $primerTema = $temasDeLaMateria->first();

            foreach ($temasDeLaMateria as $tema) {

                TopicProgress::create([
                    'user_id' => $user->id,
                    'topic_id' => $tema->id,
                    'status' => ($primerTema && $tema->id === $primerTema->id)
                        ? 'unlocked'
                        : 'locked',
                    'stars' => 0,
                    'best_score' => 0
                ]);
            }
        }

        $progreso = TopicProgress::where('user_id', $user->id)
            ->whereHas('topic.unit', function ($query) use ($id) {
                $query->where('subject_id', $id);
            })->get();

        return view('materia_detalle_Alu', compact('materia', 'progreso'));

    });


    // ======================================
    // SUBIR, VER Y ELIMINAR ARCHIVOS DE MATERIAS
    // ======================================

    Route::post('/alumno/materia/{id}/archivo', function (Request $request, $id) {
        $request->validate([
            'archivo' => 'required|mimes:pdf,docx,pptx,txt,jpg,png|max:10240'
        ], [
            'archivo.required' => 'Debes seleccionar un archivo.',
            'archivo.mimes' => 'Solo se permiten archivos PDF, Word, PowerPoint, TXT o Imágenes.',
            'archivo.max' => 'El archivo no debe pesar más de 10 MB.'
        ]);

        $file = $request->file('archivo');

        if (!$file || !$file->isValid()) {
            return back()->withErrors([
                'archivo' => 'El archivo no se subió correctamente (código de error PHP: ' . ($file ? $file->getError() : 'sin archivo') . ').'
            ]);
        }

        try {
            $path = $file->store('archivos_alumnos', 'public');

            if (!is_string($path) || $path === '') {
                return back()->withErrors([
                    'archivo' => 'No se pudo almacenar el archivo en el disco public.'
                ]);
            }

            StudentFile::create([
                'user_id' => Auth::id(),
                'subject_id' => $id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
            ]);

            return back()->with('success', '¡Archivo subido correctamente!');
        } catch (\Exception $e) {
            Log::error('Error al subir archivo de alumno: ' . $e->getMessage());
            return back()->withErrors(['archivo' => 'Error al subir el archivo: ' . $e->getMessage()]);
        }
    });


    Route::get('/alumno/archivo/{id}/ver', function ($id) {
        $archivo = StudentFile::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!Storage::disk('public')->exists($archivo->file_path)) {
            abort(404, 'El archivo no existe en el servidor.');
        }

        return Storage::disk('public')->response($archivo->file_path, $archivo->file_name, [
            'Content-Disposition' => 'inline; filename="' . $archivo->file_name . '"',
        ]);
    })->name('alumno.archivo.ver');


    Route::delete('/alumno/archivo/{id}', function ($id) {
        $archivo = StudentFile::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($archivo->file_path && $archivo->file_path !== '0' && Storage::disk('public')->exists($archivo->file_path)) {
            Storage::disk('public')->delete($archivo->file_path);
        }

        $archivo->delete();

        return back()->with('success', 'Archivo eliminado correctamente.');
    })->name('alumno.archivo.eliminar');


    // ======================================
    // PROGRESO
    // ======================================

    Route::get('/alumno/progreso', function () {

        $intentos = Attempt::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();

        $fechas = $intentos->map(fn($i) => $i->created_at->format('d M'));
        $puntajes = $intentos->map(fn($i) => $i->score);

        return view('progreso_Alu', compact('fechas', 'puntajes'));

    });


    // ======================================
    // RECOMPENSAS
    // ======================================

    Route::get('/alumno/recompensas', function () {

        $recompensas = Reward::where('school_id', Auth::user()->school_id)
            ->where('stock', '>', 0)
            ->get();

        return view('recompensas_Alu', compact('recompensas'));

    });


    Route::post('/alumno/recompensas/canjear/{id}', function ($id) {

        $user = Auth::user();

        $recompensa = Reward::where('school_id', $user->school_id)
            ->findOrFail($id);

        if ($user->points < $recompensa->cost_points) {
            return back()->with('error', 'No tienes suficientes puntos.');
        }

        if ($recompensa->stock <= 0) {
            return back()->with('error', 'Recompensa agotada.');
        }

        $user->points -= $recompensa->cost_points;
        $user->save();

        $recompensa->decrement('stock', 1);

        $user->rewards()->attach($recompensa->id);

        return back()->with(
            'success',
            '¡Has canjeado ' . $recompensa->name . ' exitosamente!'
        );

    });


    // ======================================
    // EXAMEN
    // ======================================

    Route::get('/alumno/examen/{topic_id}', function ($topic_id) {

        $tema = Topic::with('questions.options')->findOrFail($topic_id);

        return view('examen_Alu', compact('tema'));

    });


    Route::post('/alumno/examen/{topic_id}', function (Illuminate\Http\Request $request, $topic_id) {

        $tema = Topic::with('questions.options')->findOrFail($topic_id);

        $user = Auth::user();

        $correctas = 0;
        $totalPreguntas = $tema->questions->count();

        foreach ($tema->questions as $pregunta) {

            $respuestaUsuario = $request->input('pregunta_' . $pregunta->id);

            if ($respuestaUsuario) {

                $opcion = $pregunta->options->find($respuestaUsuario);

                if ($opcion && $opcion->is_correct) {
                    $correctas++;
                }
            }
        }

        $porcentaje = ($totalPreguntas > 0)
            ? ($correctas / $totalPreguntas) * 100
            : 0;

        $aprobado = $porcentaje >= 60;

        $puntosGanados = $aprobado ? $tema->points_reward : 0;

        Attempt::create([
            'user_id' => $user->id,
            'topic_id' => $tema->id,
            'score' => $porcentaje,
            'points_earned' => $puntosGanados,
            'passed' => $aprobado,
        ]);

        if ($aprobado) {

            $user->points += $puntosGanados;
            $user->save();

            $progreso = TopicProgress::where('user_id', $user->id)
                ->where('topic_id', $tema->id)
                ->first();

            if ($progreso) {

                $progreso->update([
                    'status' => 'completed',
                    'stars' => max($progreso->stars ?? 0, 3),
                    'best_score' => max($progreso->best_score ?? 0, $porcentaje)
                ]);

            } else {

                TopicProgress::create([
                    'user_id' => $user->id,
                    'topic_id' => $tema->id,
                    'status' => 'completed',
                    'stars' => 3,
                    'best_score' => $porcentaje
                ]);
            }

            $siguienteTema = Topic::whereHas('unit', function ($query) use ($tema) {
                $query->where('subject_id', $tema->unit->subject_id);
            })
                ->where(function ($query) use ($tema) {
                    $query->where('unit_id', $tema->unit_id)
                        ->where('order', '>', $tema->order);
                })
                ->orWhere(function ($query) use ($tema) {
                    $query->whereHas('unit', function ($q) use ($tema) {
                        $q->where('subject_id', $tema->unit->subject_id)
                            ->where('order', '>', $tema->unit->order);
                    });
                })
                ->orderBy('unit_id')
                ->orderBy('order')
                ->first();

            if ($siguienteTema) {

                $siguienteProgreso = TopicProgress::where('user_id', $user->id)
                    ->where('topic_id', $siguienteTema->id)
                    ->first();

                if ($siguienteProgreso) {

                    if ($siguienteProgreso->status !== 'completed') {
                        $siguienteProgreso->update([
                            'status' => 'unlocked'
                        ]);
                    }

                } else {

                    TopicProgress::create([
                        'user_id' => $user->id,
                        'topic_id' => $siguienteTema->id,
                        'status' => 'unlocked',
                        'stars' => 0,
                        'best_score' => 0
                    ]);
                }
            }
        }

        return redirect('/alumno/materia/detalle/' . $tema->unit->subject_id)
            ->with(
                'mensaje',
                $aprobado
                    ? "¡Felicidades! Has aprobado con $porcentaje% y ganado $puntosGanados puntos."
                    : "Obtuviste $porcentaje%. Necesitas al menos 60% para aprobar."
            );

    });


    // ======================================
    // IA POR TEMA (chat y cuestionario)
    // ======================================

    Route::post('/alumno/tema/{topic_id}/chat', [TopicAiController::class, 'chat'])
        ->middleware('throttle:20,1');

    Route::post('/alumno/tema/{topic_id}/cuestionario', [TopicAiController::class, 'generateQuiz'])
        ->middleware('throttle:5,1');

    Route::post('/alumno/tema/{topic_id}/cuestionario/enviar', [TopicAiController::class, 'submitQuiz'])
        ->middleware('throttle:10,1');


    // ======================================
    // CHAT
    // ======================================

    Route::post('/alumno/chat', function (Request $request) {

        return response()->json([
            'respuesta' => '¡Hola! Aún estoy aprendiendo a responder. Pronto podré ayudarte con tus dudas de ' . $request->mensaje
        ]);

    });

});


// ==========================================
// 7. RUTAS PROTEGIDAS DEL ADMINISTRADOR
// ==========================================

Route::middleware('auth')->prefix('admin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', function () {

        if (Auth::user()->role !== 'admin') {
            return redirect('/alumno/inicio');
        }

        $miEscuela = Auth::user()->school_id;

        $totalMaterias = Subject::where('school_id', $miEscuela)->count();

        $totalAlumnos = User::where('role', 'student')
            ->where('school_id', $miEscuela)
            ->count();

        return view('admin.dashboard', compact('totalMaterias', 'totalAlumnos'));

    })->name('admin.dashboard');


    // MATERIAS
    Route::get('/materias', [\App\Http\Controllers\Admin\SubjectController::class, 'index'])
        ->name('admin.materias.index');

    Route::get('/materias/crear', [\App\Http\Controllers\Admin\SubjectController::class, 'create'])
        ->name('admin.materias.create');

    Route::post('/materias', [\App\Http\Controllers\Admin\SubjectController::class, 'store'])
        ->name('admin.materias.store');

    Route::delete('/materias/{id}', [\App\Http\Controllers\Admin\SubjectController::class, 'destroy'])
        ->name('admin.materias.destroy');


    // UNIDADES
    Route::get('/materia/{subject_id}', [\App\Http\Controllers\Admin\UnitController::class, 'index'])
        ->name('admin.units.index');

    Route::post('/materia/{subject_id}/unidad', [\App\Http\Controllers\Admin\UnitController::class, 'store'])
        ->name('admin.units.store');

    Route::delete('/unidades/{id}', [\App\Http\Controllers\Admin\UnitController::class, 'destroy'])
        ->name('admin.units.destroy');


    // TEMAS
    Route::post('/unidad/{unit_id}/tema', [\App\Http\Controllers\Admin\TopicController::class, 'store'])
        ->name('admin.topics.store');

    Route::patch('/temas/{id}/puntos', [\App\Http\Controllers\Admin\TopicController::class, 'updatePoints'])
        ->name('admin.topics.update-points');

    Route::delete('/temas/{id}', [\App\Http\Controllers\Admin\TopicController::class, 'destroy'])
        ->name('admin.topics.destroy');


    // PREGUNTAS
    Route::get('/tema/{topic_id}/preguntas', [\App\Http\Controllers\Admin\QuestionController::class, 'index'])
        ->name('admin.questions.index');

    Route::post('/tema/{topic_id}/pregunta', [\App\Http\Controllers\Admin\QuestionController::class, 'store'])
        ->name('admin.questions.store');

    Route::delete('/preguntas/{id}', function ($id) {

        $pregunta = \App\Models\Question::findOrFail($id);

        $pregunta->delete();

        return back()->with('success', 'Pregunta eliminada correctamente.');

    })->name('admin.questions.destroy');


    // RECOMPENSAS
    Route::get('/recompensas', [\App\Http\Controllers\Admin\RewardController::class, 'index'])
        ->name('admin.recompensas.index');

    Route::post('/recompensas', [\App\Http\Controllers\Admin\RewardController::class, 'store'])
        ->name('admin.recompensas.store');

    Route::delete('/recompensas/{id}', [\App\Http\Controllers\Admin\RewardController::class, 'destroy'])
        ->name('admin.recompensas.destroy');


    // ALUMNOS
    Route::get('/alumnos', function () {

        $alumnos = User::where('role', 'student')
            ->where('school_id', Auth::user()->school_id)
            ->orderBy('name')
            ->get();

        return view('admin.usuarios.index', compact('alumnos'));

    })->name('admin.usuarios.index');


    Route::put('/alumnos/{id}/semestre', function (Request $request, $id) {

        $request->validate([
            'semester' => 'required|integer|min:1|max:12'
        ]);

        $alumno = User::where('school_id', Auth::user()->school_id)
            ->findOrFail($id);

        $semestersPassed = $request->semester - 1;

        $enrollmentDate = Carbon::now()->subMonths($semestersPassed * 6);

        $alumno->update([
            'semester' => $request->semester,
            'enrollment_date' => $enrollmentDate
        ]);

        return back()->with('success', 'Semestre del alumno actualizado.');

    })->name('admin.usuarios.update-semester');


    Route::delete('/alumnos/{id}', function ($id) {

        $alumno = User::where('school_id', Auth::user()->school_id)
            ->findOrFail($id);

        $alumno->delete();

        return back()->with('success', 'Alumno eliminado correctamente.');

    })->name('admin.usuarios.destroy');

});