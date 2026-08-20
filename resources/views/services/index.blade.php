@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">ACCUEIL</a> / SERVICES
        </div>
        <div class="page-title">Gestion des projets</div>
    </div>
    <a href="{{ route('services.create') }}" class="btn">+ Nouveau service</a>
</div>

<!-- BARRE DE RECHERCHE LIVE -->
<div class="toolbar" style="margin-bottom: 20px;">
    <div style="position: relative; flex: 1;">
        <input type="text" id="liveSearch" class="input" placeholder="Tapez pour filtrer instantanément (Partenaire, Projet, Ville...)" style="width: 100%; padding-left: 40px;">
        <span style="position: absolute; left: 15px; top: 1px; opacity: 0.5;">🔍</span>
    </div>
</div>

<div class="panel">
    <table id="servicesTable">
        <thead>
            <tr>
                <!-- On ajoute data-sort pour dire quelle colonne est triable et son type -->
                <th class="sortable" onclick="sortTable(0, 'string')">PARTENAIRE <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTable(1, 'string')">PROJET <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTable(2, 'number')">BUDGET TOTAL <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTable(3, 'number')">PAYÉ <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTable(4, 'date')">DATE <span class="sort-icon">⇅</span></th>
                <th>STATUT</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach($services as $s)
            <tr>
                <td class="name-cell">{{ $s->fournisseur->nom }}</td>
                <td style="font-weight: 500;">{{ $s->titre_projet }}</td>
                <!-- On met la valeur brute dans data-value pour un tri numérique précis -->
                <td class="mono" data-value="{{ $s->budget_total }}">
                    {{ number_format($s->budget_total, 2, ',', ' ') }} Dh
                </td>
                <td class="mono" data-value="{{ $s->solde_verse ? $s->budget_total : $s->avance_dh }}">
                    @php $paye = $s->solde_verse ? $s->budget_total : $s->avance_dh; @endphp
                    <strong style="color: var(--green);">{{ number_format($paye, 2, ',', ' ') }} Dh</strong>
                </td>
                <td class="mono" data-value="{{ $s->created_at->format('Ymd') }}" style="font-size: 11px;">
                    {{ $s->created_at->format('d/m/Y') }}
                </td>
                <td>
                    <span class="cachet {{ $s->statut }}">{{ str_replace('_', ' ', $s->statut) }}</span>
                </td>
                <td style="text-align: right;">
                    <a href="{{ route('services.show', $s->id) }}" class="row-link">Voir →</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
    /* Style pour indiquer que c'est cliquable */
    th.sortable { cursor: pointer; position: relative; transition: background 0.2s; }
    th.sortable:hover { background: var(--paper-2); }
    .sort-icon { font-size: 12px; margin-left: 5px; opacity: 0.3; }
    th.sorted-asc .sort-icon { opacity: 1; color: var(--teal); content: "▲"; }
    th.sorted-desc .sort-icon { opacity: 1; color: var(--teal); content: "▼"; }
    
    /* Animation fluide pour les lignes qui disparaissent */
    #tableBody tr { transition: all 0.2s ease-in-out; }
</style>

<script>
// ==========================================
// 1. RECHERCHE LIVE (AU FUR ET À MESURE)
// ==========================================
document.getElementById('liveSearch').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = ""; // Affiche
            row.style.opacity = "1";
        } else {
            row.style.display = "none"; // Cache
        }
    });
});

// ==========================================
// 2. TRI INSTANTANÉ (SANS RECHARGER)
// ==========================================
let currentSortCol = -1;
let isAsc = true;

function sortTable(colIndex, type) {
    const table = document.getElementById("servicesTable");
    const tbody = document.getElementById("tableBody");
    const rows = Array.from(tbody.rows);
    const headers = table.querySelectorAll('th');

    // Inverser le sens si on clique sur la même colonne
    if (currentSortCol === colIndex) {
        isAsc = !isAsc;
    } else {
        isAsc = true;
        currentSortCol = colIndex;
    }

    // Mise à jour visuelle des headers
    headers.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
    headers[colIndex].classList.add(isAsc ? 'sorted-asc' : 'sorted-desc');
    headers[colIndex].querySelector('.sort-icon').innerText = isAsc ? "▲" : "▼";

    // Logique de tri
    const sortedRows = rows.sort((a, b) => {
        let valA = a.cells[colIndex].getAttribute('data-value') || a.cells[colIndex].innerText.trim();
        let valB = b.cells[colIndex].getAttribute('data-value') || b.cells[colIndex].innerText.trim();

        if (type === 'number') {
            return isAsc ? valA - valB : valB - valA;
        } else if (type === 'date') {
            return isAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
        } else {
            return isAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
        }
    });

    // Ré-injecter les lignes triées dans le DOM
    tbody.append(...sortedRows);
}
</script>
@endsection