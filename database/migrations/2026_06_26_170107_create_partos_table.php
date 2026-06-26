<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('monta_id')->nullable();
            $table->uuid('madre_id');
            $table->date('fecha_parto');
            $table->integer('num_crias')->default(1);
            $table->enum('tipo_parto', ['normal', 'distocico', 'cesarea'])->default('normal');
            $table->enum('estado_madre', ['bien', 'complicaciones', 'muerta'])->default('bien');
            $table->decimal('peso_cria', 8, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('monta_id')->references('id')->on('montas')->nullOnDelete();
            $table->foreign('madre_id')->references('id')->on('animales')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partos');
    }
};