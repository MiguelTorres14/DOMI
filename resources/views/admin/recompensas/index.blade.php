@extends('Admin')

@section('title', 'Recompensas')
@section('page-title', 'Gestión de Recompensas')

@section('content')
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulario para crear nueva recompensa -->
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 30px; max-width: 720px;">
        <h3 style="margin-top: 0; margin-bottom: 6px; color: #0f172a;">Crear Nueva Recompensa</h3>
        <p style="margin-top: 0; margin-bottom: 20px; color: #64748b; font-size: 0.9rem;">
            Disponible para todos los alumnos de tu escuela, sin importar su carrera o semestre.
        </p>

        <form action="{{ route('admin.recompensas.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px; color: #334155;">Nombre de la recompensa</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Ej: Punto extra en parcial o Pase rápido"
                    style="width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;"
                >
            </div>

            <div style="margin-bottom: 16px;">
                <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px; color: #334155;">Descripción (Opcional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Describe en qué consiste la recompensa o cómo se redime..."
                    style="width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;"
                >{{ old('description') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="cost_points" style="display: block; font-weight: 600; margin-bottom: 6px; color: #334155;">Costo en puntos</label>
                    <input
                        type="number"
                        id="cost_points"
                        name="cost_points"
                        value="{{ old('cost_points', 50) }}"
                        min="1"
                        max="100000"
                        required
                        style="width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;"
                    >
                </div>

                <div>
                    <label for="stock" style="display: block; font-weight: 600; margin-bottom: 6px; color: #334155;">Unidades disponibles (Stock)</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', 10) }}"
                        min="1"
                        max="100000"
                        required
                        style="width: 100%; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box;"
                    >
                </div>
            </div>

            <button type="submit" style="background: #2563eb; color: white; padding: 12px 22px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                + Guardar Recompensa
            </button>
        </form>
    </div>

    <!-- Listado de recompensas de la escuela -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <tr>
                    <th style="padding: 15px; color: #64748b; font-weight: 600;">Recompensa</th>
                    <th style="padding: 15px; color: #64748b; font-weight: 600;">Costo</th>
                    <th style="padding: 15px; color: #64748b; font-weight: 600;">Stock</th>
                    <th style="padding: 15px; text-align: right; color: #64748b; font-weight: 600;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recompensas as $recompensa)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 15px;">
                            <div style="font-weight: 600; color: #0f172a;">{{ $recompensa->name }}</div>
                            <div style="font-size: 0.85rem; color: #64748b;">{{ $recompensa->description ?? 'Sin descripción' }}</div>
                        </td>
                        <td style="padding: 15px;">
                            <span style="background: #fef3c7; color: #b45309; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 700;">
                                {{ $recompensa->cost_points }} pts
                            </span>
                        </td>
                        <td style="padding: 15px; font-weight: 600; color: #334155;">
                            {{ $recompensa->stock }}
                        </td>
                        <td style="padding: 15px; text-align: right;">
                            <form action="{{ route('admin.recompensas.destroy', $recompensa->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar esta recompensa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ef4444; color: white; padding: 8px 14px; border: none; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 30px; text-align: center; color: #64748b;">
                            Aún no hay recompensas registradas para tu escuela.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection