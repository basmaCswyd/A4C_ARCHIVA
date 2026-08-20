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
    // 1. Enlever la catégorie du fournisseur
    Schema::table('fournisseurs', function (Blueprint $table) {
        $table->dropConstrainedForeignId('categorie_id');
    });

    // 2. L'ajouter au service
    Schema::table('services', function (Blueprint $table) {
        $table->foreignId('categorie_id')->nullable()->constrained();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            //
        });
    }
};
