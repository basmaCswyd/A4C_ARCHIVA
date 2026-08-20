<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche de Projet - {{ $service->id }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        td { border: 1px solid #000; padding: 10px; vertical-align: top; }
        .label { background-color: #f0f0f0; font-weight: bold; width: 200px; }
        .header { text-align: center; font-size: 18px; text-decoration: underline; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">FICHE DE PROJET</div>

    <table>
        <tr><td class="label">Titre de Projet</td><td>{{ $service->objet }}</td></tr>
        <tr><td class="label">Programme</td><td>{{ $service->programme }}</td></tr>
        <tr><td class="label">Ville / Région</td><td>{{ $service->ville_projet }} / {{ $service->region }}</td></tr>
        <tr><td class="label">Budget Global</td><td>{{ number_format($service->montant_total, 2) }} Dh</td></tr>
        <tr><td class="label">Avance (%)</td><td>{{ $service->avance_pourcentage }} %</td></tr>
        <tr><td class="label">Partenaire</td><td>{{ $service->fournisseur->nom }}</td></tr>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between;">
        <div style="text-align: center; width: 45%;">
            <strong>Le Partenaire</strong><br><br><br>
            {{ $service->fournisseur->nom }}
        </div>
        <div style="text-align: center; width: 45%;">
            <strong>Chef de Projet</strong><br><br><br>
            ...........................
        </div>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>