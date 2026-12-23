<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonaRequest;
use App\Models\AiPersona;
use Illuminate\Http\Request;

/**
 * CRUD persona AI milik user yang login (ASN 5 - Soal 2 no. 4).
 * Route: Route::resource('personas', PersonaController::class)->except('show');
 */
class PersonaController extends Controller
{
    public function index(Request $request)
    {
        $personas = $request->user()->aiPersonas()->latest()->get();

        if ($request->wantsJson()) {
            return response()->json($personas);
        }

        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        $persona = new AiPersona([
            'temperature' => 0.7,
            'top_p' => 0.9,
            'num_ctx' => 4096,
            'is_default' => false,
        ]);

        return view('personas.create', compact('persona'));
    }

    public function store(PersonaRequest $request)
    {
        $persona = $request->user()->aiPersonas()->create($request->validated());
        $this->syncDefault($persona);

        if ($request->wantsJson()) {
            return response()->json($persona, 201);
        }

        return redirect()->route('personas.index')->with('status', 'Persona berhasil dibuat.');
    }

    public function edit(Request $request, AiPersona $persona)
    {
        $this->ensureOwner($request, $persona);

        return view('personas.edit', compact('persona'));
    }

    public function update(PersonaRequest $request, AiPersona $persona)
    {
        $this->ensureOwner($request, $persona);

        $persona->update($request->validated());
        $this->syncDefault($persona);

        if ($request->wantsJson()) {
            return response()->json($persona);
        }

        return redirect()->route('personas.index')->with('status', 'Persona berhasil diperbarui.');
    }

    public function destroy(Request $request, AiPersona $persona)
    {
        $this->ensureOwner($request, $persona);

        $persona->delete();

        if ($request->wantsJson()) {
            return response()->noContent();
        }

        return redirect()->route('personas.index')->with('status', 'Persona berhasil dihapus.');
    }

    /** Hanya pemilik persona yang boleh mengubah / menghapus. */
    protected function ensureOwner(Request $request, AiPersona $persona): void
    {
        abort_unless((int) $persona->user_id === (int) $request->user()->id, 403);
    }

    /** Satu user hanya punya satu persona default. */
    protected function syncDefault(AiPersona $persona): void
    {
        if ($persona->is_default) {
            AiPersona::where('user_id', $persona->user_id)
                ->whereKeyNot($persona->getKey())
                ->update(['is_default' => false]);
        }
    }
}
