<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use App\Models\Service;
use App\Models\Document;
use Illuminate\Http\Request;
use App\Exports\FournisseursExport;
use App\Exports\ServicesExport;
use App\Imports\FournisseursImport;
use Maatwebsite\Excel\Facades\Excel;






class DashboardController extends Controller{
public function exportFournisseurs() {
    return Excel::download(new FournisseursExport, 'fournisseurs_archiva.xlsx');
}

public function exportServices() {
    return Excel::download(new ServicesExport, 'services_compta.xlsx');
}

public function importFournisseurs(Request $request) {
    Excel::import(new FournisseursImport, $request->file('import_file'));
    return back()->with('success', 'Importation Excel réussie !');
}



    public function index()
    {
        $now = now();
        $dans30Jours = now()->addDays(30);
			 
    $dixJours = now()->addDays(10);

    // Alertes 1 : Soldes non payés
    $alertesSolde = Service::where('solde_verse', false)->where('service_termine', true)->get();

    // Alertes 2 : Chèques proches (Échéance dans les 10 jours)
    $alertesCheques = Service::whereBetween('date_cheque', [$now->subDays(2), $dixJours])
                              ->where('solde_verse', false)
                              ->get();
        // KPI 01 : Nombre total de fournisseurs (tous)
        $totalFournisseurs = Fournisseur::count();

        // KPI : Nombre de fournisseurs ACTIFS (Calculé selon ton modèle)
        $totalFournisseursActifs = Fournisseur::all()->filter(function($f) {
            return $f->statut === 'Actif';
        })->count();

        // KPI 02 : Nombre total de services
        $totalServices = Service::count();

        // KPI : Services en cours (Contrats actifs)
        $servicesEnCours = Service::where('service_termine', false)
                                   ->whereNull('date_resiliation')
                                   ->count();

        // KPI 03 : Services - Solde dû
        $servicesSoldeDu = Service::where('service_termine', true)
                                   ->where('solde_verse', false)
                                   ->count();

        // KPI : Arrivant à expiration dans 30 jours
        $expirations = Service::where('service_termine', false)
                              ->whereBetween('date_fin_prevue', [$now, $dans30Jours])
                              ->count();

        // KPI 04 : Documents archivés
        $totalDocs = Document::count();

        // Listes pour les tableaux du bas
        $derniersFournisseurs = Fournisseur::latest()->take(5)->get();
        $alertes = Service::where('service_termine', true)
                          ->where('solde_verse', false)
                          ->with('fournisseur')
                          ->latest()
                          ->take(5)
                          ->get();

        return view('dashboard', compact(
            'totalFournisseurs',
            'totalFournisseursActifs',
            'totalServices',
            'servicesEnCours',
            'servicesSoldeDu',
            'expirations',
            'totalDocs',
            'derniersFournisseurs',
            'alertes','alertesSolde', 'alertesCheques'
        ));
    }
}