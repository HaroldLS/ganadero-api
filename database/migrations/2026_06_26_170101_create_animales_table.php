<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('finca_id');
            $table->uuid('madre_id')->nullable();
            $table->uuid('padre_id')->nullable();
            $table->string('numero_arete')->unique();
            $table->string('nombre')->nullable();
            $table->string('raza');
            $table->enum('sexo', ['M', 'F']);
            $table->date('fecha_nacimiento');
            $table->decimal('peso_nacimiento', 8, 2)->nullable();
            $table->enum('estado', ['activo', 'vendido', 'muerto', 'en_tratamiento'])->default('activo');
            $table->string('foto_url')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('finca_id')->references('id')->on('fincas')->onDelete('cascade');
            $table->foreign('madre_id')->references('id')->on('animales')->nullOnDelete();
            $table->foreign('padre_id')->references('id')->on('animales')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animales');
    }
};