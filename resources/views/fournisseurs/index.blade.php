@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">ACCUEIL</a> / FOURNISSEURS
        </div>
        <div class="page-title">Annuaire des partenaires</div>
    </div>
    <a href="{{ route('fournisseurs.create') }}" class="btn">+ Ajouter</a>
</div>

<!-- BARRE DE RECHERCHE LIVE -->
<div class="toolbar" style="margin-bottom: 20px;">
    <div style="position: relative; flex: 1;">
        <input type="text" id="liveSearchFrn" class="input" placeholder="Rechercher instantanément (Nom, Ville, ICE...)" style="width: 100%; padding-left: 40px;">
        <span style="position: absolute; left: 15px; top: 1px; opacity: 0.5;">🔍</span>
    </div>
</div>

<div class="panel">
    <table id="fournisseursTable">
        <thead>
            <tr>
                <th class="sortable" onclick="sortTableFrn(0, 'string')">RAISON SOCIALE <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTableFrn(1, 'string')">VILLE <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTableFrn(2, 'string')">ICE <span class="sort-icon">⇅</span></th>
                <th class="sortable" onclick="sortTableFrn(3, 'number')" style="text-align: center;">PROJETS ACTIFS <span class="sort-icon">⇅</span></th>
                <th>STATUT</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="frnTableBody">
            @foreach($fournisseurs as $f)
            @php
                // Calcul des projets actifs (Non terminés OU Non soldés)
                $projetsActifs = $f->services->where(function($s) {
                    return $s->service_termine == false || $s->solde_verse == false;
                })->count();
            @endphp
            <tr>
                <td>
                    <div class="name-cell">{{ $f->nom }}</div>
                    <div class="sub">{{ $f->email }}</div>
                </td>
                <td>{{ $f->ville }}</td>
                <td class="mono">{{ $f->ice ?? 'N/A' }}</td>
                <td style="text-align: center;" data-value="{{ $projetsActifs }}">
                    @if($projetsActifs > 0)
                        <span style="background: var(--teal); color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: bold;">
                            {{ $projetsActifs }}
                        </span>
                    @else
                        <span style="color: var(--ink-500); opacity: 0.5;">0</span>
                    @endif
                </td>
                <td>
                    <span class="cachet {{ $f->statut }}">
                        {{ $f->statut }}
                    </span>
                </td>
                <td style="text-align: right;">
                    <div style="display: flex; gap: 15px; justify-content: flex-end; align-items: center;">
                        <a href="{{ route('fournisseurs.show', $f->id) }}" class="row-link">Voir</a>
                        <a href="{{ route('fournisseurs.edit', $f->id) }}" style="color: var(--ochre); font-size: 13px; text-decoration: none;">Modifier</a>
                        <form action="{{ route('fournisseurs.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Supprimer ce partenaire ?');">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:var(--brick); cursor:pointer; font-size:13px;">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
    /* Design compact et interactif */
    table tbody td { padding: 8px 14px !important; vertical-align: middle; }
    th.sortable { cursor: pointer; transition: background 0.2s; position: relative; }
    th.sortable:hover { background: var(--paper-2); }
    .sort-icon { font-size: 11px; margin-left: 5px; opacity: 0.3; }
    th.sorted-asc .sort-icon { opacity: 1; color: var(--teal); }
    th.sorted-desc .sort-icon { opacity: 1; color: var(--teal); }
</style>

<script>
// ==========================================
// 1. RECHERCHE LIVE FOURNISSEURS
// ==========================================
document.getElementById('liveSearchFrn').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#frnTableBody tr');

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

// ==========================================
// 2. TRI INSTANTANÉ FOURNISSEURS
// ==========================================
let currentFrnSortCol = -1;
let isFrnAsc = true;

function sortTableFrn(colIndex, type) {
    const table = document.getElementById("fournisseursTable");
    const tbody = document.getElementById("frnTableBody");
    const rows = Array.from(tbody.rows);
    const headers = table.querySelectorAll('th');

    if (currentFrnSortCol === colIndex) {
        isFrnAsc = !isFrnAsc;
    } else {
        isFrnAsc = true;
        currentFrnSortCol = colIndex;
    }

    // Visuel
    headers.forEach(h => h.classList.remove('sorted-asc', 'sorted-desc'));
    headers[colIndex].classList.add(isFrnAsc ? 'sorted-asc' : 'sorted-desc');
    headers[colIndex].querySelector('.sort-icon').innerText = isFrnAsc ? "▲" : "▼";

    // Tri
    const sortedRows = rows.sort((a, b) => {
        let valA = a.cells[colIndex].getAttribute('data-value') || a.cells[colIndex].innerText.trim().toLowerCase();
        let valB = b.cells[colIndex].getAttribute('data-value') || b.cells[colIndex].innerText.trim().toLowerCase();

        if (type === 'number') {
            return isFrnAsc ? (parseFloat(valA) - parseFloat(valB)) : (parseFloat(valB) - parseFloat(valA));
        }
        return isFrnAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
    });

    tbody.append(...sortedRows);
}
</script>
@endsection