<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index() {
        // On compte les SERVICES et non plus les fournisseurs
        $categories = Categorie::withCount('services')->get();
        return view('categories.index', compact('categories'));
    }

    public function create() {
        return view('categories.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|unique:categories,nom',
            'couleur' => 'required'
        ]);

        $categorie = Categorie::create($request->all());

        // Support de l'ajout rapide (AJAX) dans les formulaires
        if ($request->expectsJson()) {
            return response()->json($categorie);
        }

        return redirect()->route('categories.index')->with('success', 'Catégorie créée !');
    }

    public function edit($id) {
        $categorie = Categorie::findOrFail($id);
        return view('categories.edit', compact('categorie'));
    }

    public function update(Request $request, $id) {
        $categorie = Categorie::findOrFail($id);
        $categorie->update($request->all());
        return redirect()->route('categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy($id) {
        try {
            $categorie = Categorie::findOrFail($id);
            $categorie->delete();
            return redirect()->route('categories.index')->with('success', 'Catégorie supprimée.');
        } catch (\Exception $e) {
            // Empêche le crash si des services utilisent cette catégorie
            return redirect()->route('categories.index')->with('error', 'Impossible de supprimer : cette thématique est utilisée par des projets.');
        }
    }
}