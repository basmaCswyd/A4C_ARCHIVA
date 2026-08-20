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
        // Ajout des colonnes financières
        if (!Schema::hasColumn('fournisseurs', 'banque')) {
            $table->string('banque')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'agence_banque')) {
            $table->string('agence_banque')->nullable();
        }
        if (!Schema::hasColumn('fournisseurs', 'rib')) {
            $table->string('rib')->nullable();
        }
    });
}

public function down()
{
    Schema::table('fournisseurs', function (Blueprint $table) {
        $table->dropColumn(['banque', 'agence_banque', 'rib']);
    });
}
};
