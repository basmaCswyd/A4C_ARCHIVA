@extends('layouts.app')
@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">Configuration / {{ $categorie->nom }}</div>
        <div class="page-title">Modifier la thématique</div>
    </div>
</div>

<div class="panel" style="max-width: 600px;">
    <div class="panel-body">
        <form action="{{ route('categories.update', $categorie->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-section">
                <div class="form-grid">
                    <div class="field span2">
                        <label class="req">Nom de la catégorie</label>
                        <input type="text" name="nom" value="{{ $categorie->nom }}" required>
                    </div>
                    <div class="field">
                        <label>Couleur</label>
                        <input type="color" name="couleur" value="{{ $categorie->couleur }}" style="height: 40px;">
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn secondary">Annuler</a>
                <button type="submit" class="btn">Sauvegarder les changements</button>
            </div>
        </form>
    </div>
</div>
@endsection