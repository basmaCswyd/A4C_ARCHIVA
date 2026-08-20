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
        $table->string('forme_juridique')->nullable();
        $table->string('site_web')->nullable();
        $table->string('immat_coop')->nullable(); // Registre local coopérative
        $table->string('immat_ae')->nullable();   // Auto-entrepreneur
        $table->string('poste_contact')->nullable();
        $table->string('agence_banque')->nullable();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
