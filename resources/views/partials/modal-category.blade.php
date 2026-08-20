<!-- LA MODALE STYLISÉE -->
<div id="catModal" style="display:none; position: fixed; inset: 0; background: rgba(22, 35, 31, 0.85); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div class="panel" style="width: 450px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); border: 1px solid var(--teal);">
        <div class="panel-head" style="background: var(--ink-900); color: white; display: flex; justify-content: space-between;">
            Nouvelle Catégorie
            <span onclick="toggleCatModal()" style="cursor:pointer; font-size: 20px;">&times;</span>
        </div>
        <div class="panel-body" style="background: var(--paper-3);">
            <div class="field" style="margin-bottom: 15px;">
                <label class="req">Nom de la catégorie</label>
                <input type="text" id="new_cat_name" placeholder="Ex: Santé, Social, Éducation...">
            </div>
            <div class="field" style="margin-bottom: 20px;">
                <label class="req">Couleur d'identification</label>
                <input type="color" id="new_cat_color" value="#2F6F62" style="height: 45px; cursor: pointer;">
            </div>
            <div class="form-actions" style="border: none; padding: 0; margin: 0;">
                <button type="button" class="btn secondary" onclick="toggleCatModal()">Annuler</button>
                <button type="button" class="btn" onclick="submitQuickCategory()">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleCatModal() {
        const modal = document.getElementById('catModal');
        modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
    }

    function submitQuickCategory() {
        const name = document.getElementById('new_cat_name').value;
        const color = document.getElementById('new_cat_color').value;

        if (!name) return alert("Le nom est obligatoire");

        fetch("{{ route('categories.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ nom: name, couleur: color })
        })
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('categorie_select');
            const option = new Option(data.nom, data.id, true, true);
            select.add(option);
            toggleCatModal();
            document.getElementById('new_cat_name').value = "";
        })
        .catch(error => alert("Erreur lors de l'ajout."));
    }
</script>