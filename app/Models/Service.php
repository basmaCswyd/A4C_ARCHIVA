<?php
namespace App\Models;


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
  // app/Models/Service.php

protected $fillable = [
    'titre_projet',      // Assure-toi que c'est bien le nom en base de données
    'budget_total',      // Assure-toi que c'est bien le nom en base de données
    'fournisseur_id', 
    'categorie_id', 
    'programme', 
    'ville_projet', 
    'region', 
    'date_debut', 
    'date_fin_prevue', 
    'avance_pourcentage', 
    'avance_dh', 
    'reste_pourcentage', 
    'reste_dh',
    'service_termine', 
    'solde_verse', 
    'description_projet',
    'objectif_1', 'objectif_2', 'objectif_3',
    'risque_1', 'risque_2', 'risque_3',
	'numero_cheque', 'date_cheque', 'observations', 'suivi_projet'
];

public function fournisseur() {
    return $this->belongsTo(Fournisseur::class);
}

    // RÈGLE DE GESTION : Calcul automatique du statut du service
 public function getStatutAttribute() {
    if ($this->date_resiliation) return 'résilié';
    if (!$this->service_termine) return 'encours';
    if ($this->service_termine && !$this->solde_verse) return 'solde_dû';
    return 'soldé';
}
public function documents()
{
    // C'est une relation polymorphe (Lien flexible)
    return $this->morphMany(Document::class, 'documentable');
}

public function getMontantSoldeAttribute() {
    return $this->budget_total - $this->montant_avance;
}

public function categorie() {
    return $this->belongsTo(Categorie::class);
}

public function logs() {
    return $this->hasMany(ServiceLog::class)->latest();
}

// Dans le contrôleur Update, on ajoutera :
// ServiceLog::create(['service_id' => $id, 'titre' => 'Modification', 'contenu' => 'Les infos initiales ont été modifiées', 'type' => 'automatique']);

}