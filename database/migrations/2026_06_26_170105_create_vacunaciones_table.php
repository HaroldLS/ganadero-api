<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacunaciones', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('animal_id');
            $table->uuid('vacuna_id');
            $table->date('fecha_aplicacion');
            $table->date('proxima_fecha')->nullable();
            $table->string('lote')->nullable();
            $table->string('aplicado_por')->nullable();
            $table->decimal('dosis', 8, 2)->nullable();
            $table->string('unidad_dosis')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('animal_id')->references('id')->on('animales')->onDelete('cascade');
            $table->foreign('vacuna_id')->references('id')->on('vacunas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacunaciones');
    }
};