<?php

namespace App\Imports;

use App\Models\Fournisseur;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FournisseursImport implements ToModel, WithHeadingRow
{
    public function model(array $row) {
        return new Fournisseur([
            'nom'   => $row['raison_sociale'],
            'ice'   => $row['ice'],
            'ville' => $row['ville'],
            'email' => $row['email'],
            // ... ajoute les autres champs selon les colonnes de ton Excel
        ]);
    }
}