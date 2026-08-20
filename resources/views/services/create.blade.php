@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Accueil</a> / 
            <a href="{{ route('services.index') }}">Services</a> / 
            <span style="opacity: 0.5;">Nouveau Projet</span>
        </div>
        <div class="page-title">Fiche de Projet (Convention)</div>
    </div>
</div>

<div class="panel">
    <div class="panel-body">
        <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- SECTION 1 : PARTENAIRE ET IDENTIFICATION -->
            <div class="form-section">
                <div class="form-section-title">Le Partenaire & Identification</div>
                <div class="form-grid">
                    <div class="field span2">
                        <label class="req">Sélectionner le Partenaire</label>
                        <select name="fournisseur_id" required>
                            <option value="">-- Choisir --</option>
                            @foreach($fournisseurs as $f)
                                <option value="{{ $f->id }}" {{ (isset($selected_frn) && $selected_frn == $f->id) ? 'selected' : '' }}>{{ $f->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="req">Type de projet (Catégorie)</label>
                        <div style="display: flex; gap: 5px;">
                            <select name="categorie_id" id="categorie_select" required style="flex:1">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn" onclick="toggleCatModal()">+</button>
                        </div>
                    </div>
                    <div class="field span2">
                        <label class="req">Titre de Projet</label>
                        <input type="text" name="titre_projet" required value="{{ old('titre_projet') }}" placeholder="Nom officiel du projet">
                    </div>
                    <div class="field"><label>Programme Projet</label><input type="text" name="programme" value="A4C"></div>
                    <div class="field"><label>Ville</label><input type="text" name="ville_projet"></div>
                    <div class="field"><label>Région</label><input type="text" name="region"></div>
                    <div class="field"><label>Date de lancement</label><input type="date" name="date_debut" value="{{ date('Y-m-d') }}"></div>
                    <div class="field"><label>Date prévue fin</label><input type="date" name="date_fin_prevue"></div>
                </div>
            </div>

            <!-- SECTION 2 : BUDGET & PAIEMENT (LIAISON LIVE) -->
            <div class="form-section" style="background: var(--paper-2); padding: 20px; border-radius: 4px;">
                <div class="form-section-title">Budget & Informations Chèque</div>
                <div class="form-grid">
                    <div class="field">
                        <label class="req">Budget Total (Dh)</label>
                        <input type="number" step="0.01" name="budget_total" id="budget_total" required oninput="autoCalculateBudget('pct')">
                    </div>
                    <div class="field">
                        <label>Avance (%)</label>
                        <input type="number" step="0.01" name="avance_pourcentage" id="avance_pourcentage" oninput="autoCalculateBudget('pct')">
                    </div>
                    <div class="field">
                        <label>Avance (Dh)</label>
                        <input type="number" step="0.01" name="avance_dh" id="avance_dh" oninput="autoCalculateBudget('dh')">
                    </div>
                    <div class="field">
                        <label>Reste (Dh)</label>
                        <input type="number" name="reste_dh" id="reste_dh" readonly style="background: white; border-color: var(--line);">
                    </div>
                    <div class="field">
                        <label>Reste (%)</label>
                        <input type="number" name="reste_pourcentage" id="reste_pourcentage" readonly style="background: white; border-color: var(--line);">
                    </div>
                    
                    <!-- Nouveaux champs Chèques -->
                    <div class="field">
                        <label>N° du Chèque (Avance)</label>
                        <input type="text" name="numero_cheque" placeholder="Ex: CH-88273">
                    </div>
                    <div class="field">
                        <label>Date du Chèque</label>
                        <input type="date" name="date_cheque">
                    </div>
                </div>
            </div>

            <!-- SECTION 3 : OBJECTIFS & RISQUES -->
            <div class="form-section">
                <div class="form-section-title">Contenu Technique</div>
                <div class="form-grid">
                    <div class="field span3"><label>Description du projet</label><textarea name="description_projet" rows="2"></textarea></div>
                    <div class="field"><label>Objectif 1</label><input type="text" name="objectif_1"></div>
                    <div class="field"><label>Objectif 2</label><input type="text" name="objectif_2"></div>
                    <div class="field"><label>Risque 1</label><input type="text" name="risque_1"></div>
                    <div class="field"><label>Risque 2</label><input type="text" name="risque_2"></div>
                </div>
            </div>

            <!-- SECTION 4 : PIÈCES JOINTES DU PROJET (NOUVELLE LISTE) -->
            <div class="form-section">
                <div class="form-section-title">Dossier Opérationnel (Pièces Jointes)</div>
                <div class="form-grid">
                    <div class="field"><label>Note d'accord</label><input type="file" name="file_note_accord"></div>
                    <div class="field"><label>Bon de commande</label><input type="file" name="file_bon_commande"></div>
                    <div class="field"><label>Convention & Contrat</label><input type="file" name="file_convention"></div>
                    <div class="field"><label>Copie Chèque / Ordre</label><input type="file" name="file_copie_cheque"></div>
                    <div class="field"><label>Facture</label><input type="file" name="file_facture"></div>
                    <div class="field"><label>Bon de livraison</label><input type="file" name="file_bon_livraison"></div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Confirmer et Enregistrer le Projet</button>
            </div>
        </form>
    </div>
</div>

<script>
function autoCalculateBudget(trigger) {
    const total = parseFloat(document.getElementById('budget_total').value) || 0;
    const pctInput = document.getElementById('avance_pourcentage');
    const dhInput = document.getElementById('avance_dh');
    const restePctInput = document.getElementById('reste_pourcentage');
    const resteDhInput = document.getElementById('reste_dh');

    if (total <= 0) return;

    if (trigger === 'pct') {
        const pct = parseFloat(pctInput.value) || 0;
        dhInput.value = ((total * pct) / 100).toFixed(2);
    } else if (trigger === 'dh') {
        const dh = parseFloat(dhInput.value) || 0;
        pctInput.value = ((dh / total) * 100).toFixed(2);
    }

    // Calcul du reste automatique
    const currentAvDh = parseFloat(dhInput.value) || 0;
    const currentAvPct = parseFloat(pctInput.value) || 0;

    restePctInput.value = (100 - currentAvPct).toFixed(2);
    resteDhInput.value = (total - currentAvDh).toFixed(2);
}
</script>

@include('partials.modal-category') 
@endsection