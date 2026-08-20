@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">Administration / Catégories / Nouveau</div>
        <div class="page-title">Ajouter une catégorie</div>
    </div>
</div>

<div class="panel">
    <div class="panel-body">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-section">
                <div class="form-section-title">Informations de la catégorie</div>
                <div class="form-grid">
                    <!-- Nom de la catégorie -->
                    <div class="field span2">
                        <label class="req">Nom de la catégorie</label>
                        <input type="text" name="nom" placeholder="Ex: Santé, Éducation, Énergie..." required>
                        <div class="hint">Ce nom sera affiché sur les fiches fournisseurs.</div>
                    </div>

                    <!-- Choix de la couleur (Pastille) -->
                    <div class="field">
                        <label class="req">Couleur d'identification</label>
                        <input type="color" name="couleur" value="#2F6F62" style="height: 42px; padding: 2px;">
                        <div class="hint">Utilisée pour les pastilles visuelles.</div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn secondary">Annuler</a>
                <button type="submit" class="btn">Enregistrer la catégorie</button>
            </div>
        </form>
    </div>
</div>
@endsection