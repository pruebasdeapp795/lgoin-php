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
        Schema::create('inspeccion_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspeccion_id')->constrained('inspeccions')->cascadeOnDelete();
            $table->foreignId('campo_pregunta_id')->constrained('campo_preguntas')->cascadeOnDelete();
            $table->enum('respuesta', ['SI', 'NO', 'NA']);
            $table->string('foto_path')->nullable();
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspeccion_respuestas');
    }
};
