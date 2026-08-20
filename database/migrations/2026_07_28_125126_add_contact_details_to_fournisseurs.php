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
    Schema::table('fournisseurs', function (Blueprint $table) {
        // On ajoute les colonnes qui manquent pour le contact
        if (!Schema::hasColumn('fournisseurs', 'telephone_contact')) {
            $table->string('telephone_contact')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'email_contact')) {
            $table->string('email_contact')->nullable();
        }
        
        // Par sécurité, on vérifie aussi les autres nouveaux champs
        if (!Schema::hasColumn('fournisseurs', 'forme_juridique')) {
            $table->string('forme_juridique')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'site_web')) {
            $table->string('site_web')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'immat_coop')) {
            $table->string('immat_coop')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'immat_ae')) {
            $table->string('immat_ae')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'poste_contact')) {
            $table->string('poste_contact')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'agence_banque')) {
            $table->string('agence_banque')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            //
        });
    }
};
