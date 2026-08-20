<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    // On autorise Laravel à remplir ces colonnes dans MySQL
    protected $fillable = [
        'nom', 
        'chemin', 
        'type', 
        'date_validite', 
        'documentable_id', 
        'documentable_type'
    ];

    /**
     * Relation Polymorphe
     * Permet de lier un document à un Fournisseur ou à un Service
     */
    public function documentable()
    {
        return $this->morphTo();
    }

    /**
     * Logique de statut pour le calendrier (Optionnel)
     */
    public function getStatutDocumentAttribute()
    {
        if (!$this->date_validite) return 'valide';

        $today = now();
        $expiration = \Carbon\Carbon::parse($this->date_validite);

        if ($today->gt($expiration)) return 'expiré';
        if ($today->diffInDays($expiration) <= 30) return 'alerte';

        return 'valide';
    }
}