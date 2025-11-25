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
        Schema::create('sieges', function (Blueprint $table) {
            $table->id();
            $table->string('numero'); // ex: A1, A2, B1, etc.
            $table->string('rangee'); // ex: A, B, C, etc.
            $table->integer('position'); // position dans la rangée (1, 2, 3, etc.)
            $table->enum('etat', ['disponible', 'reserve', 'hors_service'])->default('disponible');
            $table->foreignId('salle_id')->constrained('salles')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sieges');
    }
};
