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
        // On supprime la contrainte et la colonne
        if (Schema::hasColumn('fournisseurs', 'categorie_id')) {
            $table->dropConstrainedForeignId('categorie_id');
        }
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
