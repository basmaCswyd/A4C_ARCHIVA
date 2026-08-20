@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Accueil</a> / 
            <a href="{{ route('services.index') }}">Services</a> / 
            <a href="{{ route('services.show', $service->id) }}">Détail</a> / 
            <span style="opacity: 0.5;">Modifier</span>
        </div>
        <div class="page-title">Mise à jour du Projet : {{ $service->titre_projet }}</div>
    </div>
</div>

{{-- LE ENCTYPE EST INDISPENSABLE ICI --}}
<form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
    @csrf 
    @method('PUT')

    <!-- I. INFOS PROJET -->
    <div class="panel">
        <div class="panel-head">I. Informations du Projet</div>
        <div class="panel-body">
            <div class="form-grid">
                <div class="field span2">
                    <label>Titre du Projet</label>
                    <input type="text" name="titre_projet" value="{{ old('titre_projet', $service->titre_projet) }}" required>
                </div>
                <div class="field">
                    <label>Ville / Région</label>
                    <input type="text" name="ville_projet" value="{{ old('ville_projet', $service->ville_projet) }}">
                </div>
            </div>
        </div>
    </div>

    <!-- II. STATUT -->
    <div class="panel" style="border-left: 5px solid var(--ochre);">
        <div class="panel-head">II. État d'avancement & Clôture</div>
        <div class="panel-body">
            <div class="form-grid">
                <div class="field">
                    <label>Statut du Projet</label>
                    <select name="service_termine">
                        <option value="0" {{ $service->service_termine == 0 ? 'selected' : '' }}>En cours</option>
                        <option value="1" {{ $service->service_termine == 1 ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>
                <div class="field">
                    <label>Statut du Paiement</label>
                    <select name="solde_verse">
                        <option value="0" {{ $service->solde_verse == 0 ? 'selected' : '' }}>Solde Dû</option>
                        <option value="1" {{ $service->solde_verse == 1 ? 'selected' : '' }}>Soldé</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- III. BUDGET LIVE -->
    <div class="panel">
        <div class="panel-head">III. Suivi du Financement</div>
        <div class="panel-body">
            <div class="form-grid">
                <div class="field">
                    <label class="req">Budget Total (Dh)</label>
                    <input type="number" step="0.01" name="budget_total" id="budget_total" value="{{ $service->budget_total }}" oninput="updateBudget('pct')" required>
                </div>
                <div class="field">
                    <label>Avance (%)</label>
                    <input type="number" step="0.01" name="avance_pourcentage" id="avance_pourcentage" value="{{ $service->avance_pourcentage }}" oninput="updateBudget('pct')">
                </div>
                <div class="field">
                    <label>Montant Avance (Dh)</label>
                    <input type="number" step="0.01" name="avance_dh" id="avance_dh" value="{{ $service->avance_dh }}" oninput="updateBudget('dh')">
                </div>
                <div class="field">
                    <label>Reste (Dh)</label>
                    <input type="number" name="reste_dh" id="reste_dh" value="{{ $service->reste_dh }}" readonly style="background: var(--paper-2);">
                </div>
                <input type="hidden" name="reste_pourcentage" id="reste_pourcentage" value="{{ $service->reste_pourcentage }}">
            </div>
        </div>
    </div>

    <!-- IV. NOTES & CHÈQUE -->
    <div class="panel">
        <div class="panel-head">IV. Chèque & Observations</div>
        <div class="panel-body">
            <div class="form-grid">
                <div class="field"><label>N° Chèque</label><input type="text" name="numero_cheque" value="{{ $service->numero_cheque }}"></div>
                <div class="field"><label>Date Chèque</label><input type="date" name="date_cheque" value="{{ $service->date_cheque }}"></div>
                <div class="field span3"><label>Observations</label><textarea name="observations" rows="3">{{ $service->observations }}</textarea></div>
            </div>
        </div>
    </div>

    <!-- V. PIÈCES JOINTES -->
    <div class="panel">
        <div class="panel-head">V. Pièces Jointes</div>
        <div class="panel-body">
            <div class="form-grid">
                <div class="field"><label>Note d'accord</label><input type="file" name="file_note_accord"></div>
                <div class="field"><label>Bon de commande</label><input type="file" name="file_bon_commande"></div>
                <div class="field"><label>Facture</label><input type="file" name="file_facture"></div>
                <div class="field"><label>Copie Chèque</label><input type="file" name="file_copie_cheque"></div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Enregistrer les modifications</button>
    </div>
</form>

<script>
function updateBudget(source) {
    const total = parseFloat(document.getElementById('budget_total').value) || 0;
    const avPct = document.getElementById('avance_pourcentage');
    const avDh = document.getElementById('avance_dh');
    const rePct = document.getElementById('reste_pourcentage');
    const reDh = document.getElementById('reste_dh');
    if (total <= 0) return;
    if (source === 'pct') {
        avDh.value = ((total * (parseFloat(avPct.value) || 0)) / 100).toFixed(2);
    } else {
        avPct.value = (((parseFloat(avDh.value) || 0) / total) * 100).toFixed(2);
    }
    rePct.value = (100 - (parseFloat(avPct.value) || 0)).toFixed(2);
    reDh.value = (total - (parseFloat(avDh.value) || 0)).toFixed(2);
}
</script>
@endsection