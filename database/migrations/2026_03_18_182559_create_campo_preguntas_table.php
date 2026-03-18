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
        Schema::create('campo_preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_chequeo_id')->constrained('tipo_chequeos')->cascadeOnDelete();
            $table->string('texto_pregunta');
            $table->integer('orden')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campo_preguntas');
    }
};
