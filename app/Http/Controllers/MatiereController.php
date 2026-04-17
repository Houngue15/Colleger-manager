<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::orderBy('nom_matiere')->paginate(20);
        return view('matieres.index', compact('matieres'));
    }

    public function create()
    {
        return view('matieres.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_matiere'         => 'required|string|max:255|unique:matieres,nom_matiere',
            'description_matiere' => 'nullable|string|max:255',
            'coefficient'         => 'required|numeric|min:0.5|max:10',
        ]);

        Matiere::create($data);

        return redirect()->route('matieres.index')
            ->with('success', "La matière {$data['nom_matiere']} a été créée.");
    }

    public function edit(Matiere $matiere)
    {
        return view('matieres.edit', compact('matiere'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'nom_matiere'         => "required|string|max:255|unique:matieres,nom_matiere,{$matiere->matiere_id},matiere_id",
            'description_matiere' => 'nullable|string|max:255',
            'coefficient'         => 'required|numeric|min:0.5|max:10',
        ]);

        $matiere->update($data);

        return redirect()->route('matieres.index')
            ->with('success', "La matière a été mise à jour.");
    }

    public function destroy(Matiere $matiere)
    {
        if ($matiere->professeurs()->exists() || $matiere->evaluations()->exists()) {
            return back()->with('error', "Impossible de supprimer : cette matière est utilisée.");
        }

        $matiere->delete();

        return redirect()->route('matieres.index')
            ->with('success', "La matière a été supprimée.");
    }
}
