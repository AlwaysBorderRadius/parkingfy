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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id('idReserva');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('idParkingReserva');
            $table->unsignedBigInteger('idPlazaReserva');
            
            // Claves foráneas a nuestras PKs personalizadas
            $table->foreign('idParkingReserva')->references('idParking')->on('parkings')->onDelete('cascade');
            $table->foreign('idPlazaReserva')->references('idPlaza')->on('plazas')->onDelete('cascade');
            
            $table->dateTime('fechaInicio');
            $table->dateTime('fechaFin');
            
            $table->enum('estado', ['pendiente', 'en curso', 'cancelada', 'completada'])->default('pendiente');
            $table->string('matricula');
            $table->string('tipoVehiculo')->default('coche');
            $table->decimal('precioEstimado', 8, 2)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
