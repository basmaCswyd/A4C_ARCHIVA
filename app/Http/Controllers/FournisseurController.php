<?php
namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Categorie;
use Illuminate\Http\Request;

class FournisseurController extends Controller {
   public function index(Request $request) {
    $query = Fournisseur::query();
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('nom', 'like', "%$search%")->orWhere('ice', 'like', "%$search%");
    }
    $fournisseurs = $query->latest()->get();
    return view('fournisseurs.index', compact('fournisseurs'));
}

    public function create() {
        return view('fournisseurs.create', ['categories' => Categorie::all()]);
    }

   public function store(Request $request) {
    try {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email'
        ]);

        Fournisseur::create($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Partenaire ajouté.');

    } catch (\Illuminate\Database\QueryException $e) {
        // En cas d'erreur SQL (colonne manquante, etc.)
        return back()->withInput()->with('error', 'Erreur technique : Impossible d\'enregistrer dans la base de données.');
    } catch (\Exception $e) {
        // En cas d'erreur générale
        return back()->withInput()->with('error', 'Une erreur inattendue est survenue.');
    }
}

	public function show($id)
{
    // On récupère le fournisseur avec tous ses services et les catégories de ses services
    $fournisseur = Fournisseur::with(['services.categorie'])->findOrFail($id);
    
    return view('fournisseurs.show', compact('fournisseur'));
}

    public function edit($id) {
        $fournisseur = Fournisseur::findOrFail($id);
        return view('fournisseurs.edit', compact('fournisseur'));
    }


public function update(Request $request, $id) {
    $fournisseur = Fournisseur::findOrFail($id);
    // On valide en ignorant l'ID actuel pour les champs uniques (ICE)
    $request->validate([
        'nom' => 'required',
        'ice' => 'nullable|unique:fournisseurs,ice,' . $fournisseur->id,
        'email' => 'nullable|email',
    ]);
    $fournisseur->update($request->all());
    return redirect()->route('fournisseurs.show', $fournisseur->id)->with('success', 'Modifications enregistrées.');
}

    public function destroy($id) {
        Fournisseur::findOrFail($id)->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Supprimé.');
    }
	
	
	public function export($id) {
    $f = Fournisseur::findOrFail($id);
    return view('fournisseurs.print', compact('f'));
}
}