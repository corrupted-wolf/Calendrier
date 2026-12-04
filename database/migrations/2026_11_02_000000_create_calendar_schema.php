<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'Utilisateurs',
        'Participants',
        'Evenements',
        'ParticipantsEvenements',
        'Dates',
    ];

    public function up(): void
    {
        // Le schéma peut déjà exister dans les bases historiques : on l'adopte au lieu de le recréer.
        $tablesExistantes = array_filter(
            self::TABLES,
            static fn (string $table): bool => Schema::hasTable($table)
        );

        if ($tablesExistantes !== [] && count($tablesExistantes) !== count(self::TABLES)) {
            throw new RuntimeException(
                'Le schéma calendrier est incomplet. Vérifiez les tables existantes avant la migration.'
            );
        }

        $schemaExistant = $tablesExistantes !== [];

        if (! $schemaExistant) {
            $this->creerSchemaCalendrier();
        }

        Schema::create('laravel_schema_metadata', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('value');
        });
        DB::table('laravel_schema_metadata')->insert([
            'key' => 'calendar_schema',
            'value' => $schemaExistant ? 'adopted' : 'created',
        ]);

        Schema::create('password_reset_tokens', function (Blueprint $table): void {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');

        $schemaCree = Schema::hasTable('laravel_schema_metadata')
            && DB::table('laravel_schema_metadata')
                ->where('key', 'calendar_schema')
                ->value('value') === 'created';

        Schema::dropIfExists('laravel_schema_metadata');

        // Un rollback ne doit jamais supprimer les tables métier déjà présentes avant cette migration.
        if (! $schemaCree) {
            return;
        }

        Schema::dropIfExists('ParticipantsEvenements');
        Schema::dropIfExists('Evenements');
        Schema::dropIfExists('Participants');
        Schema::dropIfExists('Dates');
        Schema::dropIfExists('Utilisateurs');
    }

    private function creerSchemaCalendrier(): void
    {
        Schema::create('Utilisateurs', function (Blueprint $table): void {
            $table->increments('idUtilisateur');
            $table->string('nomUtilisateur', 50)->unique();
            $table->string('password');
            $table->string('prenom', 50)->nullable();
            $table->string('nom', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('telephone', 20)->nullable();
            $table->enum('role', ['client', 'employe', 'administrateur'])->default('client');
            $table->dateTime('dateCree')->useCurrent();
            $table->dateTime('dateModifie')->nullable();
        });

        Schema::create('Participants', function (Blueprint $table): void {
            $table->increments('idParticipant');
            $table->unsignedInteger('idUtilisateur')->nullable();
            $table->string('username', 100);
            $table->string('email', 100)->nullable();
            $table->string('telephone', 20)->nullable();
            $table->foreign('idUtilisateur')
                ->references('idUtilisateur')
                ->on('Utilisateurs')
                ->nullOnDelete();
        });

        Schema::create('Evenements', function (Blueprint $table): void {
            $table->increments('idEvenement');
            $table->string('titre', 100);
            $table->text('description')->nullable();
            $table->string('lieu', 100)->nullable();
            $table->dateTime('dateDebut');
            $table->dateTime('dateFin')->nullable();
            $table->enum('statut', ['planifie', 'en_cours', 'termine', 'annule'])->default('planifie');
            $table->unsignedInteger('creePar');
            $table->dateTime('dateCree')->useCurrent();
            $table->dateTime('modifieDate')->nullable();
            $table->foreign('creePar')
                ->references('idUtilisateur')
                ->on('Utilisateurs')
                ->restrictOnDelete();
        });

        Schema::create('ParticipantsEvenements', function (Blueprint $table): void {
            $table->unsignedInteger('idEvenement');
            $table->unsignedInteger('idParticipant');
            $table->dateTime('dateAjout')->useCurrent();
            $table->primary(['idEvenement', 'idParticipant']);
            $table->foreign('idEvenement')
                ->references('idEvenement')
                ->on('Evenements')
                ->cascadeOnDelete();
            $table->foreign('idParticipant')
                ->references('idParticipant')
                ->on('Participants')
                ->cascadeOnDelete();
        });

        Schema::create('Dates', function (Blueprint $table): void {
            $table->increments('idDate');
            $table->date('date')->unique();
            $table->string('jours', 10)->nullable();
        });
    }
};
