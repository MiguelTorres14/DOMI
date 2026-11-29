<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reward;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{
    public function index()
    {
        $recompensas = Reward::where('school_id', Auth::user()->school_id)
            ->orderByDesc('id')
            ->get();

        return view('admin.recompensas.index', compact('recompensas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cost_points' => 'required|integer|min:1|max:100000',
            'stock' => 'required|integer|min:1|max:100000',
        ]);

        Reward::create([
            'school_id' => Auth::user()->school_id,
            'name' => $request->name,
            'description' => $request->description,
            'cost_points' => $request->cost_points,
            'stock' => $request->stock,
        ]);

        return back()->with('success', 'Recompensa creada correctamente para toda tu escuela.');
    }

    public function destroy($id)
    {
        $recompensa = Reward::where('school_id', Auth::user()->school_id)
            ->findOrFail($id);

        $recompensa->delete();

        return back()->with('success', 'Recompensa eliminada correctamente.');
    }
}