<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('nom');           // ex: Contrat_Cofimex.pdf
            $table->string('chemin');        // Chemin du stockage
            $table->string('type');          // ex: Contrat signé, Devis, Attestation
            $table->date('date_validite')->nullable(); // Pour le calendrier des échéances
            
            // Cette ligne permet de lier le document à n'importe quel modèle (Fournisseur ou Service)
            $table->unsignedBigInteger('documentable_id');
            $table->string('documentable_type');
            
            $table->timestamps();});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
