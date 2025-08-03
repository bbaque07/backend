<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('espacios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->enum('estado', ['disponible', 'ocupado', 'bloqueado'])->default('disponible');
             $table->enum('tipo_vehiculo', ['carro', 'moto', 'camion'])->default('carro');
            $table->foreignId('parqueadero_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('espacios');
    }
};
