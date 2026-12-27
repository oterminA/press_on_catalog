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
        Schema::create('medidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tipo', 10)->default('manos');
            // mano/pie izquierdo (en mm)
            $table->decimal('izq_pulgar', 4, 1)->nullable();
            $table->decimal('izq_indice', 4, 1)->nullable();
            $table->decimal('izq_corazon', 4, 1)->nullable();
            $table->decimal('izq_anular', 4, 1)->nullable();
            $table->decimal('izq_menique', 4, 1)->nullable();

            // mano/pie derecho (en mm)
            $table->decimal('der_pulgar', 4, 1)->nullable();
            $table->decimal('der_indice', 4, 1)->nullable();
            $table->decimal('der_corazon', 4, 1)->nullable();
            $table->decimal('der_anular', 4, 1)->nullable();
            $table->decimal('der_menique', 4, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medidas');
    }
};
