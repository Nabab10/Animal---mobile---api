<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bovins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('ferme_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('numero_identification')->unique();
            $table->integer('age');
            $table->string('race');
            $table->date('date_naissance')->nullable();
            $table->enum('sexe', ['Mâle', 'Femelle']);

            $table->foreign('ferme_id')
                ->references('id')
                ->on('fermes')
                ->onDelete('cascade');

            $table->foreign('parent_id')
                ->references('id')
                ->on('bovins')
                ->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bovins');
    }
};
