<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */public function up()
{
    Schema::table('services', function (Blueprint $table) {
        if (!Schema::hasColumn('services', 'programme')) {
            $table->string('programme')->default('A4C')->after('titre_projet');
        }
        if (!Schema::hasColumn('services', 'ville_projet')) {
            $table->string('ville_projet')->nullable()->after('programme');
        }
        if (!Schema::hasColumn('services', 'region')) {
            $table->string('region')->nullable()->after('ville_projet');
        }
        if (!Schema::hasColumn('services', 'description_projet')) {
            $table->text('description_projet')->nullable();
        }
        if (!Schema::hasColumn('services', 'avance_pourcentage')) {
            $table->decimal('avance_pourcentage', 8, 2)->default(0);
        }
        if (!Schema::hasColumn('services', 'avance_dh')) {
            $table->decimal('avance_dh', 15, 2)->default(0);
        }
        if (!Schema::hasColumn('services', 'reste_pourcentage')) {
            $table->decimal('reste_pourcentage', 8, 2)->default(0);
        }
        if (!Schema::hasColumn('services', 'reste_dh')) {
            $table->decimal('reste_dh', 15, 2)->default(0);
        }
        if (!Schema::hasColumn('services', 'objectif_1')) {
            $table->string('objectif_1')->nullable();
        }
        if (!Schema::hasColumn('services', 'objectif_2')) {
            $table->string('objectif_2')->nullable();
        }
        if (!Schema::hasColumn('services', 'objectif_3')) {
            $table->string('objectif_3')->nullable();
        }
        if (!Schema::hasColumn('services', 'risque_1')) {
            $table->string('risque_1')->nullable();
        }
        if (!Schema::hasColumn('services', 'risque_2')) {
            $table->string('risque_2')->nullable();
        }
        if (!Schema::hasColumn('services', 'risque_3')) {
            $table->string('risque_3')->nullable();
        }
        if (!Schema::hasColumn('services', 'indicateur_1')) {
            $table->string('indicateur_1')->nullable();
        }
        if (!Schema::hasColumn('services', 'indicateur_2')) {
            $table->string('indicateur_2')->nullable();
        }
        if (!Schema::hasColumn('services', 'indicateur_3')) {
            $table->string('indicateur_3')->nullable();
        }
    });
}

public function down()
{
    Schema::table('services', function (Blueprint $table) {
        // Optionnel : pour supprimer les colonnes en cas de rollback
    });
}
};
