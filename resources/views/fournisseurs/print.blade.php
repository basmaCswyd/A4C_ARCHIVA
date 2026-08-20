<!DOCTYPE html>
<html>
<head>
    <title>Fiche Fournisseur - {{ $f->nom }}</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        .header { text-align: center; margin-bottom: 30px; font-weight: bold; font-size: 20px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 2px solid black; padding: 12px; text-align: left; }
        th { background: #f2f2f2; font-size: 14px; text-transform: uppercase; }
        .val { font-family: "Courier New", Courier, monospace; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Imprimer en PDF</button>
        <button onclick="window.history.back()">Retour</button>
    </div>

    <div class="header">Fiche de Fournisseur</div>

    <table>
        <tr><th colspan="2">Informations Générales</th></tr>
        <tr><td>Raison Sociale</td><td class="val">{{ $f->nom }}</td></tr>
        <tr><td>Adresse</td><td class="val">{{ $f->adresse }}</td></tr>
        <tr><td>Ville</td><td class="val">{{ $f->ville }}</td></tr>
        <tr><td>Forme Juridique</td><td class="val">{{ $f->forme_juridique }}</td></tr>
        <tr><td>Téléphone</td><td class="val">{{ $f->telephone }}</td></tr>
        <tr><td>Email</td><td class="val">{{ $f->email }}</td></tr>
        <tr><td>ICE</td><td class="val">{{ $f->ice }}</td></tr>
        <tr><td>IF</td><td class="val">{{ $f->if }}</td></tr>
        <tr><td>RC</td><td class="val">{{ $f->rc }}</td></tr>
    </table>

    <table>
        <tr><th colspan="2">Information de Contact</th></tr>
        <tr><td>Nom du contact</td><td class="val">{{ $f->contact_principal }}</td></tr>
        <tr><td>Poste</td><td class="val">{{ $f->poste_contact }}</td></tr>
        <tr><td>Téléphone</td><td class="val">{{ $f->telephone_contact }}</td></tr>
    </table>

    <table>
        <tr><th colspan="2">Informations Financières</th></tr>
        <tr><td>Banque</td><td class="val">{{ $f->banque }}</td></tr>
        <tr><td>RIB</td><td class="val">{{ $f->rib }}</td></tr>
    </table>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>