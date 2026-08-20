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
        $table->string('programme')->default('A4C');
        $table->string('region')->nullable();
        $table->text('description_projet')->nullable();
        
        // Finances détaillées
        $table->decimal('avance_pourcentage', 5, 2)->default(0);
        $table->decimal('avance_dh', 15, 2)->default(0);
        $table->decimal('reste_pourcentage', 5, 2)->default(0);
        $table->decimal('reste_dh', 15, 2)->default(0);

        // Objectifs, Risques, Indicateurs
        $table->string('objectif_1')->nullable();
        $table->string('objectif_2')->nullable();
        $table->string('objectif_3')->nullable();
        
        $table->string('risque_1')->nullable();
        $table->string('risque_2')->nullable();
        $table->string('risque_3')->nullable();
        
        $table->string('indicateur_1')->nullable();
        $table->string('indicateur_2')->nullable();
        $table->string('indicateur_3')->nullable();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projet', function (Blueprint $table) {
            //
        });
    }
};
