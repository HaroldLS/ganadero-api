<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('montas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('hembra_id');
            $table->uuid('macho_id')->nullable();
            $table->date('fecha_monta');
            $table->enum('tipo', ['natural', 'inseminacion_artificial'])->default('natural');
            $table->date('fecha_parto_esperado')->nullable();
            $table->enum('estado', ['pendiente', 'confirmada', 'fallida'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('hembra_id')->references('id')->on('animales')->onDelete('cascade');
            $table->foreign('macho_id')->references('id')->on('animales')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('montas');
    }
};