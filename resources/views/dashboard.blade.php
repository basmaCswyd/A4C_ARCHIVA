@extends('layouts.app')

@section('content')
<!-- 1. HEADER -->
<div class="topbar">
    <div>
        <div class="breadcrumb">ACCUEIL / ARCHIVA</div>
        <h1 class="page-title">Tableau de bord</h1>
    </div>
</div>

<!-- 2. KPI ROW (LES 4 CARTES) -->
<div class="kpi-row">
    <div class="kpi-card">
        <div class="kpi-tab">FOURNISSEURS</div>
        <div class="kpi-num">{{ $totalFournisseursActifs }}</div>
        <div class="kpi-label">Actifs (sur {{ $totalFournisseurs }})</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-tab">SERVICES</div>
        <div class="kpi-num">{{ $servicesEnCours }}</div>
        <div class="kpi-label">Missions en cours</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-tab">ALERTES</div>
        <div class="kpi-num" style="color:var(--ochre)">{{ $servicesSoldeDu }}</div>
        <div class="kpi-label">Services terminés, solde dû</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-tab">EXPIRATIONS</div>
        <div class="kpi-num" style="color:var(--brick)">{{ $expirations }}</div>
        <div class="kpi-label">Contrats finissant sous 30j</div>
    </div>
</div>

<!-- 3. SECTION EXPORT/IMPORT (SOUS LES KPIS - PLEINE LARGEUR) -->
<div class="excel-utility-bar">
    <div class="utility-info">
        <span class="icon">📊</span>
        <div>
            <strong>Outils de Gestion Excel</strong>
            <p>Exportez vos bilans ou importez des partenaires en masse.</p>
        </div>
    </div>

    <div class="utility-actions">
        <!-- Exports -->
        <div class="export-group">
            <a href="{{ route('export.fournisseurs') }}" class="btn-util">Export Partenaires</a>
            <a href="{{ route('export.services') }}" class="btn-util">Export Finances</a>
        </div>

        <!-- Import Rapide -->
        <form action="{{ route('import.fournisseurs') }}" method="POST" enctype="multipart/form-data" class="import-mini-form">
            @csrf
            <input type="file" name="import_file" id="import_file" onchange="this.form.submit()">
            <label for="import_file">📥 Charger un Excel...</label>
        </form>
    </div>
</div>

<!-- 4. DATA TABLES (DERNIERS PARTENAIRES & PAIEMENTS) -->
<div style="display:grid; grid-template-columns: 1.4fr 1fr; gap:18px; margin-top: 20px;">
    <!-- Derniers Partenaires -->
    <div class="panel">
        <div class="panel-head">Derniers partenaires ajoutés</div>
        <div class="panel-body">
            <table>
                <!-- Trouve cette boucle dans ton code et remplace-la par celle-ci -->
				@foreach($derniersFournisseurs as $df)
				<tr>
					<td><strong>{{ $df->nom }}</strong></td>
					<td class="sub">{{ $df->ville }}</td>
					<!-- Correction : On utilise $df partout ici -->
					<td><span class="cachet {{ strtolower($df->statut) }}">{{ $df->statut }}</span></td>
				</tr>
				@endforeach
            </table>
        </div>
    </div>

    <!-- Paiements en attente -->
    <div class="panel">
        <div class="panel-head">Paiements en attente</div>
        <div class="panel-body">
            @foreach($alertes as $a)
            <div class="alert-row">
                <div class="alert-dot o"></div>
                <div style="flex:1"><strong>{{ $a->fournisseur->nom }}</strong><br><small>{{ $a->titre_projet }}</small></div>
                <div class="mono" style="color:var(--ochre)">{{ number_format($a->budget_total - $a->avance_dh, 2) }} MAD</div>
            </div>
            @endforeach
        </div>
		
		
    </div>
	
	<div class="panel">
    <div class="panel-head">⚠️ Alertes Prioritaires (10 jours)</div>
    <div class="panel-body">
        @foreach($alertesCheques as $c)
            <div class="alert-row">
                <div class="alert-dot r"></div>
                <div><strong>Chèque à décaisser :</strong> {{ $c->fournisseur->nom }}</div>
                <div class="alert-meta">Le {{ date('d/m', strtotime($c->date_cheque)) }}</div>
            </div>
        @endforeach
        
        @foreach($alertesSolde as $s)
            <div class="alert-row">
                <div class="alert-dot o"></div>
                <div><strong>Solde en attente :</strong> {{ $s->titre_projet }}</div>
                <div class="alert-meta">{{ number_format($s->reste_dh, 2) }} Dh</div>
            </div>
        @endforeach
    </div>
</div>
</div>
@endsection