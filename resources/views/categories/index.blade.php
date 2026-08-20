@extends('layouts.app')
@section('content')
<div class="topbar">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Accueil</a> / Configuration</div>
        <div class="page-title">Thématiques de Projets</div>
    </div>
    <a href="{{ route('categories.create') }}" class="btn">+ Nouvelle Catégorie</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
    @foreach($categories as $cat)
    <div class="panel" style="border-top: 4px solid {{ $cat->couleur }};">
        <div class="panel-body">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <h3 style="margin:0; font-family: var(--display);">{{ $cat->nom }}</h3>
                    <p style="font-size: 11px; color: var(--ink-500); margin-top: 5px;">
                        {{ $cat->services_count }} MISSIONS ENREGISTRÉES
                    </p>
                </div>
                <div style="width:15px; height:15px; border-radius:50%; background:{{ $cat->couleur }}"></div>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 15px; border-top: 1px dashed var(--line); padding-top: 15px;">
                <a href="{{ route('categories.edit', $cat->id) }}" class="row-link" style="font-size: 12px;">Modifier</a>
                
                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:none; border:none; color:var(--brick); cursor:pointer; font-size: 12px; font-weight: 500;">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>


<!-- Logique pour l'ajout rapide -->
<script>
function openAddCategoryModal() {
    let name = prompt("Entrez le nom de la nouvelle catégorie (ex: Éducation, Logistique, Artisanat) :");
    
    if (name && name.trim() !== "") {
        // Création d'un formulaire invisible pour envoyer la donnée
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('categories.store') }}";
        
        let csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        let nameInput = document.createElement('input');
        nameInput.type = 'hidden';
        nameInput.name = 'nom';
        nameInput.value = name;
        
        form.appendChild(csrfInput);
        form.appendChild(nameInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection