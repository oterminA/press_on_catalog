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
        Schema::table('disenios', function (Blueprint $table) {
            $table->boolean('es_stock')->default(true); //para mi, todos los sets son de stock y después vienen los personalizados
            $table->integer('stock_disponible')->nullable();
            $table->foreignId('forma_id')->nullable()->constrained('formas')->nullOnDelete();
            $table->foreignId('largo_id')->nullable()->constrained('largos')->nullOnDelete();
            $table->foreignId('talle_id')->nullable()->constrained('talles')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disenios', function (Blueprint $table) {
            //
        });
    }
};
