<?php

namespace App\Http\Controllers;

use App\Models\Structure;

class AdminStructureController extends Controller
{
    public function index()
    {
        $structures = Structure::with(['ville', 'utilisateur'])
            ->orderByRaw("FIELD(statut, 'en_attente', 'valide', 'suspendu')")
            ->orderBy('nom')
            ->get();

        return view('admin.structures', compact('structures'));
    }

    public function valider(Structure $structure)
    {
        $structure->update(['statut' => 'valide']);

        return back()->with('succes', $structure->nom . ' est validée.');
    }

    public function suspendre(Structure $structure)
    {
        $structure->update(['statut' => 'suspendu']);

        return back()->with('succes', $structure->nom . ' est suspendue.');
    }
}
