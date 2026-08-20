<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run() {
    $cat = \App\Models\Categorie::create(['nom' => 'Informatique', 'couleur' => '#2F6F62']);
    
    $frn = \App\Models\Fournisseur::create([
        'nom' => 'Cofimex SARL',
        'ice' => '0012345678',
        'if' => '40123456',
        'rc' => '78421',
        'ville' => 'Casablanca',
        'email' => 'contact@cofimex.ma',
        'telephone' => '0522000000',
        'contact_principal' => 'Mme Berrada',
        'rib' => '0077800001234567890',
        'categorie_id' => $cat->id
    ]);
}
}
