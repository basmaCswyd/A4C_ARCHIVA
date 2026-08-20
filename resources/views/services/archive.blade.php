@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">Archivage</div>
        <div class="page-title">Dossiers Clos (Soldés)</div>
    </div>
</div>

<div class="panel">
    <table>
        <thead>
            <tr>
                
                <th>Fournisseur / Association</th>
                <th>titre_projet</th>
                <th>Date Clôture</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($archives as $a)
            <tr>
                
                <td class="name-cell">{{ $a->fournisseur->nom }}</td>
                <td>{{ $a->titre_projet }}</td>
                <td class="mono">{{ $a->updated_at->format('d/m/Y') }}</td>
                <td><a href="{{ route('services.show', $a->id) }}" class="row-link">Consulter l'archive →</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection