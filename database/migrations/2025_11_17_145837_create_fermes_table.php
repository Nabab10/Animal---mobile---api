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
        Schema::create('fermes', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('numero_identification', 36)->unique();
            $table->string('nom');
            $table->string('commune')->nullable();
            $table->string('ville')->nullable();
            $table->string('departement')->nullable();
            $table->decimal('latitude');
            $table->decimal('longitude');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fermes');
    }
};
