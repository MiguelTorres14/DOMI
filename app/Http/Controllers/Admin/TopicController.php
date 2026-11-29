<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topic;
use App\Models\Unit;
use App\Models\TopicProgress;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    public function store(Request $request, $unit_id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'points_reward' => 'nullable|integer|min:0|max:10000'
        ]);

        $unidad = Unit::findOrFail($unit_id);

        $tema = Topic::create([
            'unit_id' => $unit_id,
            'name' => $request->name,
            'order' => Topic::where('unit_id', $unit_id)->count() + 1,
            'points_reward' => $request->input('points_reward', 20)
        ]);

        // Desbloquear este tema para todos los alumnos existentes
        $alumnos = User::where('role', 'student')->get();
        foreach ($alumnos as $alumno) {
            TopicProgress::firstOrCreate([
                'user_id' => $alumno->id,
                'topic_id' => $tema->id,
            ], [
                'status' => 'unlocked',
                'stars' => 0,
                'best_score' => 0
            ]);
        }

        return back()->with('success', 'Tema agregado correctamente.');
    }

    public function updatePoints(Request $request, $id)
    {
        $request->validate([
            'points_reward' => 'required|integer|min:0|max:10000'
        ]);

        $tema = Topic::findOrFail($id);
        if ($tema->unit->subject->school_id !== Auth::user()->school_id) abort(403);

        $tema->update([
            'points_reward' => $request->points_reward
        ]);

        return back()->with('success', 'Puntos del examen actualizados.');
    }

    public function destroy($id)
    {
        $tema = Topic::findOrFail($id);
        if ($tema->unit->subject->school_id !== Auth::user()->school_id) abort(403);

        $tema->delete();
        return back()->with('success', 'Tema eliminado correctamente.');
    }
}