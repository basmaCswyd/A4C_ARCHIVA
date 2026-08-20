<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fournisseur;
use App\Models\Service;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;
use App\Models\Document; 
class StatistiqueController extends Controller
{
	public function index(Request $request)
{
    // On récupère l'année depuis l'URL, sinon année en cours
    $year = $request->get('year', date('Y'));

    // 1. KPIs Financiers (Filtrés par année)
    $engagementTotal = Service::whereYear('date_debut', $year)->sum('budget_total');
    $payéRéel = Service::whereYear('date_debut', $year)->sum('avance_dh') 
               + Service::whereYear('date_debut', $year)->where('solde_verse', true)->sum('reste_dh');
    $detteTotale = Service::where('solde_verse', false)->sum('reste_dh'); // Dette globale (toutes années)
    $nbProjets = Service::whereYear('date_debut', $year)->count();

    // 2. Graphique mensuel (Bars fixes)
    $lancementsMensuels = Service::select(DB::raw('MONTH(date_debut) as mois'), DB::raw('count(*) as total'))
        ->whereYear('date_debut', $year)
        ->groupBy('mois')->get()->pluck('total', 'mois')->toArray();
    
    $dataLancements = [];
    for($i=1; $i<=12; $i++) { $dataLancements[$i] = $lancementsMensuels[$i] ?? 0; }
    $maxLancement = count($dataLancements) > 0 ? max($dataLancements) : 1;

    // 3. Top 5 Partenaires (Filtré par année)
    $topPartenaires = Fournisseur::withSum(['services as budget_total_partenaire' => function($q) use ($year) {
        $q->whereYear('date_debut', $year);
    }], 'budget_total')
    ->orderBy('budget_total_partenaire', 'desc')
    ->take(5)
    ->get();

    // 4. Analyse par Thématique (Remplace la géographie)
    $statsCategories = Categorie::withSum(['services as total_investi' => function($q) use ($year) {
        $q->whereYear('date_debut', $year);
    }], 'budget_total')
    ->get();

    return view('statistiques', compact(
        'year', 'engagementTotal', 'payéRéel', 'detteTotale', 'nbProjets',
        'dataLancements', 'topPartenaires', 'statsCategories', 'maxLancement'
    ));
}
}