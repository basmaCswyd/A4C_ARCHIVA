@extends('layouts.app')
@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb">Fournisseurs / Nouveau</div>
        <div class="page-title">Fiche de Fournisseur</div>
    </div>
</div>

<div class="panel">
    <div class="panel-body">
        <form action="{{ route('fournisseurs.store') }}" method="POST">
            @csrf

            <!-- SECTION 1 : INFORMATIONS GÉNÉRALES -->
            <div class="form-section">
                <div class="form-section-title">Informations Générales</div>
                <div class="form-grid">
                    <div class="field span2"><label class="req">Raison Sociale</label><input type="text" name="nom" required></div>
                    <div class="field"><label class="req">Forme Juridique</label><input type="text" name="forme_juridique" placeholder="SARL, SA, Association..."></div>
                    <div class="field span2"><label class="req">Adresse</label><input type="text" name="adresse" required></div>
                    <div class="field"><label>Ville</label><input type="text" name="ville"></div>
                    <div class="field"><label class="req">Téléphone</label><input type="text" name="telephone" required></div>
                    <div class="field"><label class="req">Email</label><input type="email" name="email" required></div>
                    <div class="field"><label>Site web</label><input type="text" name="site_web"></div>
                    <div class="field"><label class="req">Numéro ICE</label><input type="text" name="ice"></div>
                    <div class="field"><label class="req">Identifiant Fiscal (IF)</label><input type="text" name="if"></div>
                    <div class="field"><label>Immatriculation registre local (Coopérative)</label><input type="text" name="immat_coop"></div>
                    <div class="field"><label>Immatriculation registre National (AE)</label><input type="text" name="immat_ae"></div>
                    <div class="field"><label class="req">Numéro de Registre de Commerce (RC)</label><input type="text" name="rc"></div>
                </div>
            </div>

            <!-- SECTION 2 : INFORMATION DE CONTACT -->
            <div class="form-section">
                <div class="form-section-title">Information de Contact</div>
                <div class="form-grid">
                    <div class="field"><label class="req">Nom du contact principal</label><input type="text" name="contact_principal"></div>
                    <div class="field"><label class="req">Poste</label><input type="text" name="poste_contact"></div>
                    <div class="field"><label class="req">Téléphone du contact</label><input type="text" name="telephone_contact"></div>
                    <div class="field"><label>Email du contact</label><input type="email" name="email_contact"></div>
                </div>
            </div>

            <!-- SECTION 3 : INFORMATIONS FINANCIÈRES -->
            <div class="form-section">
                <div class="form-section-title">Informations Financières</div>
                <div class="form-grid">
                    <div class="field"><label class="req">Banque du Fournisseur</label><input type="text" name="banque"></div>
                    <div class="field"><label class="req">Nom de l'Agence</label><input type="text" name="agence_banque"></div>
                    <div class="field span2"><label class="req">RIB (24 chiffres)</label><input type="text" name="rib" placeholder="00000 00000 00000000000 00"></div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Enregistrer le Fournisseur</button>
            </div>
        </form>
    </div>
</div>
@endsection