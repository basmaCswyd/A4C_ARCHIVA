@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">Fournisseurs / {{ $fournisseur->nom }} / Modifier</div>
        <div class="page-title">Modifier la Fiche Fournisseur</div>
    </div>
</div>

<div class="panel">
    <div class="panel-body">
        <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Indispensable pour la modification -->

            <!-- SECTION 1 : INFORMATIONS GÉNÉRALES -->
            <div class="form-section">
                <div class="form-section-title">Informations Générales</div>
                <div class="form-grid">
                    <div class="field span2">
                        <label class="req">Raison Sociale</label>
                        <input type="text" name="nom" value="{{ $fournisseur->nom }}" required>
                    </div>
                    <div class="field">
                        <label>Forme Juridique</label>
                        <input type="text" name="forme_juridique" value="{{ $fournisseur->forme_juridique }}" placeholder="SARL, SA, Association...">
                    </div>
                    <div class="field span2">
                        <label class="req">Adresse</label>
                        <input type="text" name="adresse" value="{{ $fournisseur->adresse }}" required>
                    </div>
                    <div class="field">
                        <label>Ville</label>
                        <input type="text" name="ville" value="{{ $fournisseur->ville }}">
                    </div>
                    <div class="field">
                        <label class="req">Téléphone</label>
                        <input type="text" name="telephone" value="{{ $fournisseur->telephone }}" required>
                    </div>
                    <div class="field">
                        <label class="req">Email</label>
                        <input type="email" name="email" value="{{ $fournisseur->email }}" required>
                    </div>
                    <div class="field">
                        <label>Site web</label>
                        <input type="text" name="site_web" value="{{ $fournisseur->site_web }}">
                    </div>
                    <div class="field">
                        <label>Numéro ICE</label>
                        <input type="text" name="ice" value="{{ $fournisseur->ice }}">
                    </div>
                    <div class="field">
                        <label>Identifiant Fiscal (IF)</label>
                        <input type="text" name="if" value="{{ $fournisseur->if }}">
                    </div>
                    <div class="field">
                        <label>Immat. Coopérative</label>
                        <input type="text" name="immat_coop" value="{{ $fournisseur->immat_coop }}">
                    </div>
                    <div class="field">
                        <label>Immat. Auto-Entrepreneur</label>
                        <input type="text" name="immat_ae" value="{{ $fournisseur->immat_ae }}">
                    </div>
                    <div class="field">
                        <label>Numéro RC</label>
                        <input type="text" name="rc" value="{{ $fournisseur->rc }}">
                    </div>
                </div>
            </div>

            <!-- SECTION 2 : INFORMATION DE CONTACT -->
            <div class="form-section">
                <div class="form-section-title">Information de Contact</div>
                <div class="form-grid">
                    <div class="field">
                        <label>Nom du contact principal</label>
                        <input type="text" name="contact_principal" value="{{ $fournisseur->contact_principal }}">
                    </div>
                    <div class="field">
                        <label>Poste</label>
                        <input type="text" name="poste_contact" value="{{ $fournisseur->poste_contact }}">
                    </div>
                    <div class="field">
                        <label>Téléphone du contact</label>
                        <input type="text" name="telephone_contact" value="{{ $fournisseur->telephone_contact }}">
                    </div>
                    <div class="field">
                        <label>Email du contact</label>
                        <input type="email" name="email_contact" value="{{ $fournisseur->email_contact }}">
                    </div>
                </div>
            </div>

            <!-- SECTION 3 : INFORMATIONS FINANCIÈRES -->
            <div class="form-section">
                <div class="form-section-title">Informations Financières</div>
                <div class="form-grid">
                    <div class="field">
                        <label>Banque du Fournisseur</label>
                        <input type="text" name="banque" value="{{ $fournisseur->banque }}">
                    </div>
                    <div class="field">
                        <label>Nom de l'Agence</label>
                        <input type="text" name="agence_banque" value="{{ $fournisseur->agence_banque }}">
                    </div>
                    <div class="field span2">
                        <label>RIB (24 chiffres)</label>
                        <input type="text" name="rib" value="{{ $fournisseur->rib }}">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('fournisseurs.show', $fournisseur->id) }}" class="btn secondary">Annuler</a>
                <button type="submit" class="btn">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@endsection