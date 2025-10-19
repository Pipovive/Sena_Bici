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
        Schema::create('alquileres', function (Blueprint $table) {
        $table->id();
        $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('bicicleta_id')->constrained('bicicletas')->onDelete('cascade');
        $table->dateTime('hora_inicio');
        $table->dateTime('hora_fin')->nullable();
        $table->decimal('tiempo_total', 8, 2)->nullable();
        $table->decimal('valor', 10, 2)->nullable();
        $table->enum('estado', ['en_curso', 'finalizado'])->default('en_curso');
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
