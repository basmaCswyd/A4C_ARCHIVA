<?php

namespace App\Exports;

use App\Models\Fournisseur;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FournisseursExport implements FromCollection, WithHeadings
{
    public function collection() {
        return Fournisseur::select('nom', 'ice', 'if', 'rc', 'ville', 'telephone', 'email', 'banque', 'rib')->get();
    }

    public function headings(): array {
        return ["Raison Sociale", "ICE", "IF", "RC", "Ville", "Téléphone", "Email", "Banque", "RIB"];
    }
}