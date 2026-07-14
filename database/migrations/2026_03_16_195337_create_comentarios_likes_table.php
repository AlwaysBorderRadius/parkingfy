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
        Schema::create('comentarios_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('idComentario');
            $table->foreign('idComentario')->references('idComentario')->on('comentarios')->onDelete('cascade');
            $table->timestamps();

            // Evitar likes duplicados del mismo usuario al mismo comentario
            $table->unique(['user_id', 'idComentario']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comentarios_likes');
    }
};
