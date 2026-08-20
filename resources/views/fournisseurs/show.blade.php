@extends('layouts.app')

@section('content')
<style>
    /* Style spécifique pour l'accordéon et la grille */
    .collapsible-head {
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .collapsible-head:hover {
        background: #fdfdfd;
    }
    .collapsible-head .icon {
        font-size: 18px;
        transition: transform 0.3s;
    }
    .active-toggle .icon {
        transform: rotate(180deg);
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    .info-item {
        border-bottom: 1px solid var(--paper-2);
        padding-bottom: 8px;
    }
    .info-item .l {
        font-family: var(--mono);
        font-size: 11px;
        color: var(--ink-500);
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .info-item .v {
        font-weight: 600;
        font-size: 14px;
        color: var(--ink-900);
    }
</style>

<div class="topbar">
    <div>
        <div class="breadcrumb">Fournisseurs / Consultation</div>
        <div class="page-title">{{ $fournisseur->nom }}</div>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('fournisseurs.export', $fournisseur->id) }}" target="_blank" class="btn">
            Exporter Fiche (PDF)
        </a>
        <a href="{{ route('fournisseurs.edit', $fournisseur->id) }}" class="btn secondary">
            Modifier
        </a>
    </div>
</div>

<!-- PARTIE 1 : INFORMATIONS PERSONNELLES / GÉNÉRALES (COLLAPSIBLE) -->
<div class="panel">
    <div class="panel-head collapsible-head active-toggle" onclick="toggleSection('sectionInfo', this)">
        <span>I. Informations du Partenaire (Général, Contact & Finances)</span>
        <span class="icon">▼</span>
    </div>
    <div id="sectionInfo" class="panel-body">
        <!-- Grille d'informations -->
        <div class="info-grid">
            <!-- Bloc Général -->
            <div class="info-item"><div class="l">Raison Sociale</div><div class="v">{{ $fournisseur->nom }}</div></div>
            <div class="info-item"><div class="l">Forme Juridique</div><div class="v">{{ $fournisseur->forme_juridique ?? 'N/A' }}</div></div>
            <div class="info-item"><div class="l">Ville / Pays</div><div class="v">{{ $fournisseur->ville }} / {{ $fournisseur->pays ?? 'Maroc' }}</div></div>
            <div class="info-item"><div class="l">ICE</div><div class="v mono">{{ $fournisseur->ice ?? 'N/A' }}</div></div>
            <div class="info-item"><div class="l">IF / RC</div><div class="v mono">{{ $fournisseur->if ?? 'N/A' }} / {{ $fournisseur->rc ?? 'N/A' }}</div></div>
            
            <!-- Bloc Contact -->
            <div class="info-item"><div class="l">Contact Principal</div><div class="v">{{ $fournisseur->contact_principal ?? 'N/A' }}</div></div>
            <div class="info-item"><div class="l">Poste</div><div class="v">{{ $fournisseur->poste_contact ?? 'N/A' }}</div></div>
            <div class="info-item"><div class="l">Téléphone</div><div class="v">{{ $fournisseur->telephone }}</div></div>
            <div class="info-item"><div class="l">Email</div><div class="v">{{ $fournisseur->email }}</div></div>
            
            <!-- Bloc Finances -->
            <div class="info-item"><div class="l">Banque</div><div class="v">{{ $fournisseur->banque ?? 'N/A' }}</div></div>
            <div class="info-item"><div class="l">Agence</div><div class="v">{{ $fournisseur->agence_banque ?? 'N/A' }}</div></div>
            <div class="info-item span2"><div class="l">RIB</div><div class="v mono">{{ $fournisseur->rib ?? 'N/A' }}</div></div>
        </div>
    </div>
</div>

<!-- PARTIE 2 : PROJETS ASSOCIÉS (COLLAPSIBLE) -->
<div class="panel">
    <div class="panel-head collapsible-head active-toggle" onclick="toggleSection('sectionProjets', this)">
        <span>II. Missions & Projets associés ({{ $fournisseur->services->count() }})</span>
        <span class="icon">▼</span>
    </div>
    <div id="sectionProjets" class="panel-body">
        @if($fournisseur->services->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Titre du Projet</th>
                    <th>Budget Total</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($fournisseur->services as $service)
                <tr>
                    <!-- Correction de la balise strong/small ici -->
                    <td><strong>{{ $service->titre_projet }}</strong></td>
                    
                    <!-- Affichage du budget -->
                    <td class="mono">{{ number_format($service->budget_total, 2, ',', ' ') }} Dh</td>
                    
                    <!-- Badge de statut -->
                    <td>
                        <span class="cachet {{ $service->statut }}">
                            {{ str_replace('_', ' ', $service->statut) }}
                        </span>
                    </td>
                    
                    <td><a href="{{ route('services.show', $service->id) }}" class="row-link">Ouvrir Projet →</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div style="text-align: center; padding: 20px; color: var(--ink-500);">
                Aucun projet enregistré pour ce partenaire.
            </div>
        @endif
    </div>
</div>

<script>
    // Fonction pour réduire ou étendre les sections
    function toggleSection(id, element) {
        const section = document.getElementById(id);
        if (section.style.display === "none") {
            section.style.display = "block";
            element.classList.add('active-toggle');
        } else {
            section.style.display = "none";
            element.classList.remove('active-toggle');
        }
    }
</script>
@endsection