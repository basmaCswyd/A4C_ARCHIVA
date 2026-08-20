@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">ARCHIVA / PERFORMANCE</div>
        <div class="page-title">Rapport d'Activité {{ $year }}</div>
    </div>
    <div style="display:flex; gap:10px; align-items:center;">
        <!-- FILTRE PAR ANNÉE (INTERACTIF) -->
        <form action="{{ route('statistiques') }}" method="GET" id="yearForm">
            <select name="year" onchange="document.getElementById('yearForm').submit()" class="input" style="width: 130px; font-weight: bold; border: 2px solid var(--teal);">
                @for($i = date('Y'); $i >= 2022; $i--)
                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>Exercice {{ $i }}</option>
                @endfor
            </select>
        </form>
        <button class="btn" onclick="window.print()">📥 PDF</button>
    </div>
</div>

<!-- KPI ROW -->
<div class="kpi-row">
    <div class="kpi-card" style="border-top: 3px solid var(--teal)">
        <div class="kpi-tab">ENGAGEMENT</div>
        <div class="kpi-num">{{ number_format($engagementTotal, 0, ',', ' ') }} <small>Dh</small></div>
        <div class="kpi-label">Signé en {{ $year }}</div>
    </div>
    <div class="kpi-card" style="border-top: 3px solid var(--green)">
        <div class="kpi-tab">DÉCAISSÉ</div>
        <div class="kpi-num" style="color:var(--green)">{{ number_format($payéRéel, 0, ',', ' ') }} <small>Dh</small></div>
        <div class="kpi-label">Cash réel sorti</div>
    </div>
    <div class="kpi-card" style="border-top: 3px solid var(--ochre)">
        <div class="kpi-tab">RESTE À PAYER</div>
        <div class="kpi-num" style="color:var(--ochre)">{{ number_format($detteTotale, 0, ',', ' ') }} <small>Dh</small></div>
        <div class="kpi-label">Dette globale (Encours)</div>
    </div>
    <div class="kpi-card" style="border-top: 3px solid var(--ink-900)">
        <div class="kpi-tab">PROJETS</div>
        <div class="kpi-num">{{ $nbProjets }}</div>
        <div class="kpi-label">Dossiers ouverts</div>
    </div>
</div>

<div class="stat-two" style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 20px; margin-top: 20px;">
    
    <!-- GRAPH 1 : RYTHME MENSUEL -->
    <div class="panel">
        <div class="panel-head">📈 Rythme de signature mensuel (Projets)</div>
        <div class="panel-body">
            <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 180px; border-bottom: 2px solid var(--line); padding-bottom: 10px;">
                @foreach($dataLancements as $mois => $total)
                    @php $h = ($total / ($maxLancement ?: 1)) * 100; @endphp
                    <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%;">
                        <span style="font-size: 10px; font-weight: bold; margin-bottom: 5px;">{{ $total ?: '' }}</span>
                        <div style="width: 65%; background: var(--teal); height: {{ $h }}%; border-radius: 3px 3px 0 0; min-height: {{ $total > 0 ? '3px' : '0' }};"></div>
                        <span style="font-size: 8px; margin-top: 8px; color: var(--ink-500); font-family: var(--mono);">M{{ $mois }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- GRAPH 2 : TOP PARTENAIRES FINANCIERS -->
    <div class="panel">
        <div class="panel-head">🏆 Top 5 Partenaires (Volume Dh)</div>
        <div class="panel-body">
            @forelse($topPartenaires as $tp)
                @if($tp->budget_total_partenaire > 0)
                @php $p = ($tp->budget_total_partenaire / ($engagementTotal ?: 1)) * 100; @endphp
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px;">
                        <strong style="text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px;">{{ $tp->nom }}</strong>
                        <span class="mono">{{ number_format($tp->budget_total_partenaire, 0, ',', ' ') }} Dh</span>
                    </div>
                    <div class="track" style="height: 8px; background: var(--paper-2); border-radius: 4px; overflow: hidden;">
                        <div class="fill" style="width: {{ $p }}%; background: var(--teal); height: 100%;"></div>
                    </div>
                </div>
                @endif
            @empty
                <p style="text-align:center; padding:20px; color:var(--ink-500);">Aucune donnée pour cette année.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- SECTION : RÉPARTITION PAR THÉMATIQUE (BIG BOY DESIGN) -->
<div class="panel" style="margin-top: 20px;">
    <div class="panel-head">📂 Répartition des investissements par Thématique ({{ $year }})</div>
    <div class="panel-body" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px;">
        @foreach($statsCategories as $cat)
            <div style="border: 1px solid var(--line); padding: 15px; border-radius: 8px; border-left: 5px solid {{ $cat->couleur }}; background: white;">
                <div style="font-size: 10px; color: var(--ink-500); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">{{ $cat->nom }}</div>
                <div style="font-size: 16px; font-weight: 800; color: var(--ink-900);">
                    {{ number_format($cat->total_investi ?? 0, 0, ',', ' ') }} <small style="font-size: 10px;">Dh</small>
                </div>
                <div style="font-size: 11px; margin-top: 5px; color: var(--ink-500);">
                    @php $p_cat = $engagementTotal > 0 ? (($cat->total_investi ?? 0) / $engagementTotal) * 100 : 0; @endphp
                    Poids budgétaire : <strong>{{ round($p_cat, 1) }}%</strong>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection