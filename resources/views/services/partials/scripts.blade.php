<script>
function autoCalculate(trigger) {
    const total = parseFloat(document.getElementById('budget_total').value) || 0;
    const avPct = document.getElementById('avance_pourcentage');
    const avDh = document.getElementById('avance_dh');
    const rePct = document.getElementById('reste_pourcentage');
    const reDh = document.getElementById('reste_dh');

    if (total > 0) {
        if (trigger === 'pct') {
            avDh.value = ((total * parseFloat(avPct.value || 0)) / 100).toFixed(2);
        } else if (trigger === 'dh') {
            avPct.value = ((parseFloat(avDh.value || 0) / total) * 100).toFixed(2);
        }
        
        // Calcul du Reste automatique
        rePct.value = (100 - parseFloat(avPct.value || 0)).toFixed(2);
        reDh.value = (total - parseFloat(avDh.value || 0)).toFixed(2);
    }
}
</script>