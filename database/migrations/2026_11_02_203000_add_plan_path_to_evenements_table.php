<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Le fichier est stocké sur le disque; la base ne conserve que son chemin.
        Schema::table('Evenements', function (Blueprint $table): void {
            $table->string('planFichier')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('Evenements', function (Blueprint $table): void {
            $table->dropColumn('planFichier');
        });
    }
};
