<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom', 'couleur'];

    // Changement : Une catégorie a plusieurs services (et non plus fournisseurs)
    public function services()
    {
        return $this->hasMany(Service::class);
    }
}