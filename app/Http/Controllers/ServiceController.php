<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Fournisseur;
use App\Models\Document;
use Illuminate\Http\Request;
use App\Models\Categorie; 
use Illuminate\Support\Facades\Storage;
use App\Models\ServiceLog;


class ServiceController extends Controller
{
	
	
	
	
	// 1. Enregistrer une observation (Bouton Observation)
public function storeLog(Request $request, $id)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'contenu' => 'required',
    ]);

    ServiceLog::create([
        'service_id' => $id,
        'titre' => $request->titre,
        'contenu' => $request->contenu,
        'type' => 'manuel'
    ]);

    return back()->with('success', 'Observation ajoutée au journal de suivi.');
}

// 2. Clôturer le projet (Bouton Clôturer)
public function closeService(Request $request, $id)
{
    $service = Service::findOrFail($id);

    if ($request->status_cloture == 'total') {
        // Règle Big Boy : On force le paiement et la fin pour l'archive
        $service->update([
            'service_termine' => true,
            'solde_verse' => true
        ]);
        $titre = "Clôture Totale";
        $msg = "Le projet a été clôturé et archivé.";
    } else {
        $service->update(['service_termine' => true]);
        $titre = "Clôture Partielle";
        $msg = "Le projet est marqué terminé, mais le solde reste dû.";
    }

    ServiceLog::create([
        'service_id' => $id,
        'titre' => $titre,
        'contenu' => $request->contenu ?? 'Projet clôturé par l\'administrateur.',
        'type' => 'cloture'
    ]);

    return redirect()->route('services.index')->with('success', $msg);
}



// Liste des services ACTIFS
public function index(Request $request)
{
    // On définit les colonnes autorisées pour éviter les injections SQL
    $sortableColumns = ['titre_projet', 'budget_total', 'created_at', 'fournisseur_nom'];
    
    $sortBy = in_array($request->get('sort_by'), $sortableColumns) ? $request->get('sort_by') : 'created_at';
    $order = $request->get('order') === 'asc' ? 'asc' : 'desc';

    $query = Service::where(function($q) {
        $q->where('service_termine', false)->orWhere('solde_verse', false);
    })->with(['fournisseur', 'categorie']);

    // Recherche large
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('titre_projet', 'LIKE', "%{$search}%")
              ->orWhereHas('fournisseur', function($sq) use ($search) {
                  $sq->where('nom', 'LIKE', "%{$search}%");
              });
        });
    }

    // Logique de tri
    if ($sortBy === 'fournisseur_nom') {
        // Tri spécial pour une colonne liée (nom du fournisseur)
        $query->join('fournisseurs', 'services.fournisseur_id', '=', 'fournisseurs.id')
              ->orderBy('fournisseurs.nom', $order)
              ->select('services.*');
    } else {
        $query->orderBy($sortBy, $order);
    }

    $services = $query->get();

    return view('services.index', compact('services', 'sortBy', 'order'));
}

    public function create(Request $request)
{
    $fournisseurs = Fournisseur::all();
    $categories = Categorie::all(); // On récupère les catégories ici !
    
    // On attrape l'ID passé dans l'URL par le redirect précédent
    $selected_frn = $request->query('fournisseur_id');

    return view('services.create', compact('fournisseurs', 'categories', 'selected_frn'));
}


public function store(Request $request)
{
    // 1. Création du service
    $service = Service::create($request->all());

    // 2. Liste des documents spécifiques à traiter
    $documentTypes = [
        'file_note_accord' => "Note d'accord",
        'file_bon_commande' => "Bon de commande",
        'file_convention' => "Convention & Contrat",
        'file_copie_cheque' => "Copie Chèque / Ordre",
        'file_facture' => "Facture",
        'file_bon_livraison' => "Bon de livraison"
    ];

    foreach ($documentTypes as $inputName => $label) {
        if ($request->hasFile($inputName)) {
            $path = $request->file($inputName)->store('services/documents', 'public');
            
            \App\Models\Document::create([
                'nom' => $request->file($inputName)->getClientOriginalName(),
                'chemin' => $path,
                'type' => $label,
                'documentable_id' => $service->id,
                'documentable_type' => Service::class,
            ]);
        }
    }

    return redirect()->route('services.index')->with('success', 'Projet et pièces jointes enregistrés.');
}

// Ajouter la méthode print
public function export($id) {
    $service = Service::with('fournisseur')->findOrFail($id);
    return view('services.print', compact('service'));
}





public function edit($id) {
    $service = Service::findOrFail($id);
    $fournisseurs = Fournisseur::all();
    $categories = Categorie::all();
    return view('services.edit', compact('service', 'fournisseurs', 'categories'));
}public function update(Request $request, $id)
{
    $service = Service::findOrFail($id);
    
    // 1. On capture l'état AVANT la modification
    $oldData = $service->getAttributes();
    
    // 2. On met à jour
    $service->update($request->all());

    // 3. LOGIQUE DE TRAÇABILITÉ DÉTAILLÉE
    $changements = [];
    $champsInteressants = [
        'titre_projet' => 'Titre',
        'budget_total' => 'Budget',
        'avance_dh' => 'Montant Avance',
        'numero_cheque' => 'N° Chèque',
        'service_termine' => 'État Projet',
        'solde_verse' => 'État Paiement'
    ];

    foreach ($champsInteressants as $key => $label) {
        // On compare la valeur brute
        if ($oldData[$key] != $service->$key) {
            $oldValue = $oldData[$key] ?? 'vide';
            $newValue = $service->$key ?? 'vide';
            
            // Formatage spécial pour les booleens (0/1)
            if($key == 'service_termine' || $key == 'solde_verse') {
                $oldValue = $oldValue ? 'OUI' : 'NON';
                $newValue = $newValue ? 'OUI' : 'NON';
            }

            $changements[] = "$label : [ $oldValue ] ➔ [ $newValue ]";
        }
    }

    // 4. On crée le log détaillé s'il y a des changements
    if (count($changements) > 0) {
        \App\Models\ServiceLog::create([
            'service_id' => $id,
            'titre' => 'Modification des données',
            'contenu' => implode("\n", $changements),
            'type' => 'automatique'
        ]);
    }

    // 5. GESTION DES DOCUMENTS (Vérification stricte)
    $files = [
        'file_note_accord' => "Note d'accord",
        'file_bon_commande' => "Bon de commande",
        'file_convention' => "Convention & Contrat",
        'file_copie_cheque' => "Copie Chèque",
        'file_facture' => "Facture",
        'file_bon_livraison' => "Bon de livraison"
    ];

    foreach ($files as $input => $type) {
        if ($request->hasFile($input)) {
            $path = $request->file($input)->store('services/documents', 'public');
            \App\Models\Document::create([
                'nom' => $request->file($input)->getClientOriginalName(),
                'chemin' => $path,
                'type' => $type,
                'documentable_id' => $service->id,
                'documentable_type' => Service::class,
            ]);
            
            // On log aussi l'ajout du fichier
            \App\Models\ServiceLog::create([
                'service_id' => $id,
                'titre' => "Nouveau document joint",
                'contenu' => "Le fichier '$type' a été ajouté au dossier.",
                'type' => 'automatique'
            ]);
        }
    }

    return redirect()->route('services.show', $id)->with('success', 'Mise à jour réussie.');
}



public function destroy($id)
{
    $service = Service::findOrFail($id);
    $service->delete();

    return redirect()->route('services.index')->with('success', 'Service supprimé avec succès.');
}



public function show($id) {
    $service = Service::with(['fournisseur', 'documents', 'logs' => function($q) {
        $q->latest();
    }])->findOrFail($id);
    
    return view('services.show', compact('service'));
}



public function archive() {
    // Uniquement ce qui est FINI et PAYÉ
    $archives = Service::where('service_termine', true)
                       ->where('solde_verse', true)
                       ->with('fournisseur')->latest()->get();

    return view('services.archive', compact('archives'));
}

}

