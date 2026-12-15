<?php

use App\Models\Categoria;
use App\Models\Disenio;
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
        Schema::create('categoria_disenio', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Categoria::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Disenio::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categoria_disenio');
    }
};
