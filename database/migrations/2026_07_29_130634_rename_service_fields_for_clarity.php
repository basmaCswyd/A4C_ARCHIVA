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
    Schema::table('services', function (Blueprint $table) {
        if (Schema::hasColumn('services', 'titre_projet')) {
            $table->renameColumn('titre_projet', 'titre_projet');
        }
        if (Schema::hasColumn('services', 'budget_total')) {
            $table->renameColumn('budget_total', 'budget_total');
        }
    });
}

public function down()
{
    // Pour pouvoir revenir en arrière
    Schema::table('services', function (Blueprint $table) {
        $table->renameColumn('titre_projet', 'titre_projet');
        $table->renameColumn('budget_total', 'budget_total');
    });
}
};
