@extends('layouts.app')

@section('content')
<style>
    .info-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .info-item .l { font-size: 11px; color: #5C6B63; text-transform: uppercase; margin-bottom: 5px; font-family: monospace; }
    .info-item .v { font-weight: 700; color: #16231F; font-size: 14px; }
    .budget-box { background: white; border: 1px solid #D7D9CD; padding: 20px; border-radius: 10px; border-left: 6px solid #2F6F62; }
    .doc-card { background: white; border: 1px solid #D7D9CD; border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 10px; }
</style>

<!-- ALERTE CHAMPS MANQUANTS -->
@php
    $manquants = [];
    if(!$service->description_projet) $manquants[] = "Description";
    if(!$service->numero_cheque) $manquants[] = "N° Chèque";
    if(!$service->date_cheque) $manquants[] = "Date Chèque";
@endphp

<div class="topbar">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">ACCUEIL</a> / <a href="{{ route('services.index') }}">SERVICES</a> / DÉTAIL
        </div>
        <div class="page-title">{{ $service->titre_projet }}</div>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('services.export', $service->id) }}" target="_blank" class="btn">🖨️ Imprimer</a>
        <button class="btn secondary" onclick="openM('modalObs')">📝 Note Suivi</button>
        <a href="{{ route('services.edit', $service->id) }}" class="btn secondary">Modifier</a>
        <button class="btn" style="background:#A33B2A; color:white; border:none;" onclick="openM('modalClose')">🔒 Clôturer</button>
    </div>
</div>

@if(count($manquants) > 0)
    <div style="background: #FFF4E5; border: 1px solid #FFCC80; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; color: #663C00;">
        <strong>⚠️ Dossier incomplet :</strong> Il manque ({{ implode(', ', $manquants) }}). 
        <a href="{{ route('services.edit', $service->id) }}" style="font-weight: bold; color: #663C00;">Compléter ici →</a>
    </div>
@endif

<!-- I. INFOS -->
<div class="panel">
    <div class="panel-head">I. Identification du Projet</div>
    <div class="panel-body">
        <div class="info-grid">
            <div class="info-item"><div class="l">Partenaire</div><div class="v">{{ $service->fournisseur->nom }}</div></div>
            <div class="info-item"><div class="l">Ville / Région</div><div class="v">{{ $service->ville_projet }} / {{ $service->region }}</div></div>
            <div class="info-item"><div class="l">Statut</div><div class="v"><span class="cachet {{ $service->statut }}">{{ $service->statut }}</span></div></div>
        </div>
    </div>
</div>

<!-- II. BUDGET -->
<div class="panel">
    <div class="panel-head">II. Financement</div>
    <div class="panel-body">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="budget-box"><div class="l">Budget Total</div><div style="font-size:22px; font-weight:800;">{{ number_format($service->budget_total, 2) }} Dh</div></div>
            <div class="budget-box" style="border-left-color: #3F7D4A;"><div class="l">Avance Payée</div><div style="font-size:22px; font-weight:800; color:#3F7D4A;">{{ number_format($service->avance_dh, 2) }} Dh</div></div>
            <div class="budget-box" style="border-left-color: #B4832E;"><div class="l">Reste à Libérer</div><div style="font-size:22px; font-weight:800; color:#B4832E;">{{ number_format($service->reste_dh, 2) }} Dh</div></div>
        </div>
    </div>
</div>

<!-- III. DOCUMENTS -->
<div class="panel">
    <div class="panel-head">III. Pièces Jointes</div>
    <div class="panel-body">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
            @forelse($service->documents as $doc)
                <div class="doc-card">
                    <span>📄</span>
                    <div style="overflow: hidden;">
                        <div style="font-size: 9px; font-weight: bold; color: var(--teal);">{{ strtoupper($doc->type) }}</div>
                        <div style="font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $doc->nom }}</div>
                        <a href="{{ asset('storage/' . $doc->chemin) }}" target="_blank" class="row-link" style="font-size: 11px;">Ouvrir</a>
                    </div>
                </div>
            @empty
                <p style="color: #666; font-style: italic;">Aucun document.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- IV. JOURNAL -->
<div class="panel">
    <div class="panel-head">IV. Journal de Suivi (Cliquable)</div>
    <div class="panel-body" style="padding:0;">
        <table style="width:100%; border-collapse: collapse;">
            @foreach($service->logs as $log)
                <tr style="cursor:pointer; border-bottom:1px solid #eee;" onclick="showD('{{ $log->titre }}', `{!! nl2br(e($log->contenu)) !!}`)">
                    <td style="padding:15px; width:100px; font-size:11px; color:#666;">{{ $log->created_at->format('d/m/Y') }}</td>
                    <td style="padding:15px;">
                        <span class="cachet {{ $log->type }}" style="font-size:8px;">{{ $log->type }}</span>
                        <div style="font-weight:bold; margin-top:5px;">{{ $log->titre }}</div>
                    </td>
                    <td style="padding:15px; text-align:right; color:var(--teal);">Détails →</td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

<!-- --- MODALES --- -->
<div id="modalDetail" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center;">
    <div class="panel" style="width:500px;">
        <div class="panel-head" id="mT"></div>
        <div class="panel-body">
            <div id="mC" style="white-space: pre-wrap; background:#f9f9f9; padding:15px; border-radius:6px; font-size:13px; line-height:1.5;"></div>
            <div class="form-actions"><button class="btn" onclick="closeM('modalDetail')">Fermer</button></div>
        </div>
    </div>
</div>

<div id="modalObs" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:999; align-items:center; justify-content:center;">
    <div class="panel" style="width:450px;">
        <div class="panel-head">Ajouter une note</div>
        <form action="{{ route('services.logs.store', $service->id) }}" method="POST" class="panel-body">
            @csrf
            <div class="field"><label>Titre</label><input type="text" name="titre" required></div>
            <div class="field"><label>Détails</label><textarea name="contenu" rows="4" required></textarea></div>
            <div class="form-actions">
                <button type="button" class="btn secondary" onclick="closeM('modalObs')">Annuler</button>
                <button type="submit" class="btn">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<div id="modalClose" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:999; align-items:center; justify-content:center;">
    <div class="panel" style="width:450px;">
        <div class="panel-head">Clôturer le projet</div>
        <form action="{{ route('services.close', $service->id) }}" method="POST" class="panel-body">
            @csrf
            <div class="field">
                <label>Type de clôture</label>
                <select name="status_cloture">
                    <option value="total">✅ Complet (Vers Archivage)</option>
                    <option value="partiel">⚠️ Incomplet (Reste solde dû)</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="button" class="btn secondary" onclick="closeM('modalClose')">Annuler</button>
                <button type="submit" class="btn">Confirmer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openM(id) { document.getElementById(id).style.display = 'flex'; }
    function closeM(id) { document.getElementById(id).style.display = 'none'; }
    function showD(t, c) {
        document.getElementById('mT').innerText = t;
        document.getElementById('mC').innerHTML = c;
        openM('modalDetail');
    }
</script>
@endsection