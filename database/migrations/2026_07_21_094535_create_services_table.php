<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('numero')->unique();    // ex: CT-2026-041
        $table->string('titre_projet');               // ex: Maintenance parc informatique
        $table->date('date_debut');
        $table->date('date_fin_prevue');
        
        // Finances
        $table->decimal('budget_total', 15, 2);
        $table->decimal('montant_avance', 15, 2)->default(0);
        $table->boolean('avance_versee')->default(false);
        $table->date('date_paiement_avance')->nullable();
        
        // Clôture
        $table->boolean('service_termine')->default(false);
        $table->boolean('solde_verse')->default(false);
        $table->date('date_paiement_solde')->nullable();
        $table->date('date_resiliation')->nullable();
        
        // Responsable interne
        $table->string('responsable');

        // Clé étrangère vers fournisseur
        $table->foreignId('fournisseur_id')->constrained('fournisseurs')->onDelete('cascade');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
