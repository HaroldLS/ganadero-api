<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enfermedades', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('animal_id');
            $table->string('diagnostico');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->text('tratamiento')->nullable();
            $table->string('medicamento')->nullable();
            $table->decimal('costo', 10, 2)->nullable();
            $table->string('veterinario')->nullable();
            $table->enum('estado', ['en_tratamiento', 'recuperado', 'muerto'])->default('en_tratamiento');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('animal_id')->references('id')->on('animales')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enfermedades');
    }
};