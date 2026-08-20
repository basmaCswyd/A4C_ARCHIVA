<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Archiva — Gestion Fournisseurs</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ time() }}">
    <link href="https://fonts.googleapis.com/css2?family=Zilla+Slab:wght@400;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
<div class="app">
    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">Archiva<small>Gestion fournisseurs</small></div>

    <div class="nav-group">
        <!-- Tableau de bord -->
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>Tableau de bord
        </a>

        <!-- Fournisseurs -->
        <a href="{{ route('fournisseurs.index') }}" class="nav-item {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>Fournisseurs
        </a>

        <!-- Services -->
        <a href="{{ route('services.index') }}" class="nav-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <span class="nav-icon">▧</span>Services
        </a>

        <!-- Archivage -->
        <a href="{{ route('archive') }}" class="nav-item {{ request()->routeIs('archive') ? 'active' : '' }}">
            <span class="nav-icon">▥</span>Archivage
        </a>
    </div>
<a href="{{ route('statistiques') }}" class="nav-item {{ request()->routeIs('statistiques') ? 'active' : '' }}">
    <span class="nav-icon">◫</span>Statistiques
</a>
    <div class="nav-group">
        <div class="nav-label">Administration</div>
        
        <!-- CATÉGORIES (C'est ici que ça bloquait sans doute) -->
        <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="nav-icon">◈</span>Catégories
        </a>
        
        
    </div>

    <div class="sidebar-foot">
        <div class="avatar">SK</div>
        <div>Sidahmane Khalid<br><span style="opacity:.7"></span></div>
    </div>
</div>

  <main>
    <!-- Message de Succès (Bandeau Vert) -->
    @if(session('success'))
        <div style="background: var(--green); color: white; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-family: var(--mono); font-size: 13px;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Message d'Erreur Système (Bandeau Rouge) -->
    @if(session('error'))
        <div style="background: var(--brick); color: white; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-family: var(--mono); font-size: 13px;">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <!-- Erreurs de Validation (Formulaire) -->
    @if($errors->any())
        <div style="background: #F1D9D3; color: var(--brick); padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid var(--brick);">
            <ul style="margin:0; padding-left: 20px; font-size: 13px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

       
 
</div>
</body>
</html>