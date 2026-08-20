<?php

namespace App\Exports;

use App\Models\Service;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ServicesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection() {
        return Service::with('fournisseur')->get();
    }

    public function map($service): array {
        return [
            $service->titre_projet,
            $service->fournisseur->nom,
            $service->budget_total . ' Dh',
            $service->avance_dh . ' Dh',
            $service->reste_dh . ' Dh',
            $service->statut,
            $service->date_debut,
        ];
    }

    public function headings(): array {
        return ["Projet", "Partenaire", "Budget Total", "Avance Payée", "Reste à payer", "Statut", "Date Lancement"];
    }
}