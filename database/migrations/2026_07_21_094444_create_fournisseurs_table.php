<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('fournisseurs', function (Blueprint $table) {
    $table->id();
    $table->string('nom'); // Obligatoire
    $table->string('ice')->nullable()->unique(); // Optionnel
    $table->string('if')->nullable();            // Optionnel
    $table->string('rc')->nullable();            // Optionnel
    $table->string('ville')->nullable();
    $table->string('email')->nullable();         // Optionnel (mais conseillé)
	$table->string('adresse')->nullable(); 
    $table->string('telephone')->nullable();
    $table->string('contact_principal')->nullable();
    $table->string('rib')->nullable();
    $table->text('notes')->nullable();
    $table->foreignId('categorie_id')->constrained();
    $table->timestamps();
});
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
