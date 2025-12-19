<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('boeufs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ferme_id')->constrained('fermes')->onDelete('cascade');
            $table->string('nom')->nullable();
            $table->string('numero_identification')->unique();
            $table->integer('age')->nullable();
            $table->string('race')->nullable();
            $table->enum('statut', ['sain', 'malade', 'gestation'])->default('sain');
            $table->date('date_naissance')->nullable();
            $table->enum('sexe', ['Mâle', 'Femelle'])->nullable();
            $table->decimal('poids', 8, 2)->nullable();
            $table->string('maladie')->nullable();
            $table->date('date_derniere_vaccination')->nullable();
            $table->date('date_prochaine_vaccination')->nullable();
            $table->text('medicaments')->nullable();
            $table->date('date_derniere_insemination')->nullable();
            $table->date('date_accouchement_prevu')->nullable();
            $table->integer('nombre_veaux')->nullable();
            $table->text('regime_alimentaire')->nullable();
            $table->text('supplements')->nullable();
            $table->decimal('production_laitiere', 8, 2)->nullable();
            $table->integer('duree_lactation')->nullable();
            $table->date('date_acquisition')->nullable();
            $table->string('origine')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boeufs');
    }
};
