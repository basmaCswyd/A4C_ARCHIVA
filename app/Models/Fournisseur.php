<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
   protected $fillable = [
    'nom', 
    'adresse', 
    'ville', 
    'forme_juridique', 
    'telephone', 
    'email', 
    'site_web', 
    'ice', 
    'if', 
    'immat_coop', 
    'immat_ae', 
    'rc',
    'contact_principal', 
    'poste_contact', 
    'telephone_contact', 
    'email_contact',
    'banque',           // <--- Doit être exactement ce nom
    'agence_banque',    // <--- Doit être exactement ce nom
    'rib',              // <--- Doit être exactement ce nom
    'notes'
];

    // Relation : Un fournisseur a plusieurs services
    public function services() {
        return $this->hasMany(Service::class);
    }

public function documents()
{
    // C'est une relation polymorphe (Lien flexible)
    return $this->morphMany(Document::class, 'documentable');
}
    // RÈGLE DE GESTION : Statut automatique du fournisseur
    public function getStatutAttribute() {
        // Actif si au moins un service est "En cours" ou "Solde dû"
        $isActif = $this->services()->where(function($q) {
            $q->where('service_termine', false)
              ->orWhere('solde_verse', false);
        })->exists();

        return $isActif ? 'Actif' : 'Inactif';
    }
}