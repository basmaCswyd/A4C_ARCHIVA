<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('services', function (Blueprint $table) {
        // On vérifie si la colonne existe avant de la supprimer
        if (Schema::hasColumn('services', 'numero')) {
            $table->dropColumn('numero');
        }
    });
}

public function down()
{
    Schema::table('services', function (Blueprint $table) {
        $table->string('numero')->nullable();
    });
}
};
