<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EleveController extends Controller
{
    public function index(Request $request)
    {
        $query = Eleve::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('sexe')) {
            $query->where('sexe', $request->sexe);
        }

        $eleves = $query->orderBy('nom_eleve')->paginate(20)->withQueryString();

        return view('eleves.index', compact('eleves'));
    }

    public function create()
    {
        return view('eleves.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_eleve'        => 'required|string|max:255',
            'prenom_eleve'     => 'required|string|max:255',
            'sexe'             => 'required|in:Masculin,Féminin',
            'date_naissance'   => 'required|date|before:today',
            'lieu_naissance'   => 'required|string|max:255',
            'adresse'          => 'required|string|max:255',
            'tuteur'           => 'nullable|string|max:255',
            'telephone_tuteur' => 'nullable|string|max:20',
            'photo'            => 'nullable|image|max:2048',
        ]);

        // Génération automatique du matricule
        $data['matricule'] = $this->genererMatricule();

        // Upload photo
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('eleves', 'public');
        }

        $eleve = Eleve::create($data);

        return redirect()->route('eleves.show', $eleve)
            ->with('success', "L'élève {$eleve->nom_complet} a été créé avec le matricule {$eleve->matricule}.");
    }

    public function show(Eleve $eleve)
    {
        $eleve->load([
            'inscriptions.classe',
            'inscriptions.serie',
            'inscriptions.anneeScolaire',
        ]);

        $inscriptionCourante = $eleve->inscriptionCourante();

        return view('eleves.show', compact('eleve', 'inscriptionCourante'));
    }

    public function edit(Eleve $eleve)
    {
        return view('eleves.edit', compact('eleve'));
    }

    public function update(Request $request, Eleve $eleve)
    {
        $data = $request->validate([
            'nom_eleve'        => 'required|string|max:255',
            'prenom_eleve'     => 'required|string|max:255',
            'sexe'             => 'required|in:Masculin,Féminin',
            'date_naissance'   => 'required|date|before:today',
            'lieu_naissance'   => 'required|string|max:255',
            'adresse'          => 'required|string|max:255',
            'tuteur'           => 'nullable|string|max:255',
            'telephone_tuteur' => 'nullable|string|max:20',
            'photo'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($eleve->photo) {
                \Storage::disk('public')->delete($eleve->photo);
            }
            $data['photo'] = $request->file('photo')->store('eleves', 'public');
        }

        $eleve->update($data);

        return redirect()->route('eleves.show', $eleve)
            ->with('success', "Les informations de {$eleve->nom_complet} ont été mises à jour.");
    }

    public function destroy(Eleve $eleve)
    {
        // Vérifier s'il a des inscriptions
        if ($eleve->inscriptions()->exists()) {
            return back()->with('error', "Impossible de supprimer {$eleve->nom_complet} : il a des inscriptions enregistrées.");
        }

        if ($eleve->photo) {
            \Storage::disk('public')->delete($eleve->photo);
        }

        $nom = $eleve->nom_complet;
        $eleve->delete();

        return redirect()->route('eleves.index')
            ->with('success', "L'élève {$nom} a été supprimé.");
    }

    // ── Helpers privés ───────────────────────────────────────────────────────

    private function genererMatricule(): string
    {
        $annee    = date('Y');
        $derniere = Eleve::where('matricule', 'like', "{$annee}%")
            ->orderByDesc('matricule')
            ->value('matricule');

        $numero = $derniere ? (intval(substr($derniere, 4)) + 1) : 1;

        return $annee . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }
}
