<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Career;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index()
    {
        $materias = Subject::with('careers')->where('school_id', Auth::user()->school_id)->get();
        return view('admin.materias.index', compact('materias'));
    }

    public function create()
    {
        $carreras = Career::where('school_id', Auth::user()->school_id)->get();
        return view('admin.materias.create', compact('carreras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'careers' => 'required|array|min:1', // Al menos una carrera
            'careers.*.id' => 'required|exists:careers,id',
            'careers.*.semester' => 'required|integer|min:1|max:12'
        ]);

        $materia = Subject::create([
            'name' => $request->name,
            'description' => $request->description,
            'school_id' => Auth::user()->school_id,
        ]);

        // Sincronizamos las carreras y sus semestres
        $syncData = [];
        foreach ($request->careers as $career) {
            $syncData[$career['id']] = ['semester' => $career['semester']];
        }
        $materia->careers()->sync($syncData);

        return redirect()->route('admin.materias.index')->with('success', 'Materia creada exitosamente.');
    }

    public function destroy($id)
    {
        $materia = Subject::where('school_id', Auth::user()->school_id)->findOrFail($id);
        $materia->delete();
        return back()->with('success', 'Materia eliminada correctamente.');
    }
}