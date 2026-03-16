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
        
        // Schema::create('turnos', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

            Schema::create('turnos', function (Blueprint $table) {
            $table->id();

            // OPM001, OBR005, etc.
            $table->string('numero')->unique();

            // ioma, obra_social, particular, perfumeria
            $table->enum('tipo', [
                'ioma_pami',
                'obra_social',
                'particular',
                'perfumeria'
            ]);

            // estado real del sistema
            $table->enum('estado', [
                'pendiente',
                'llamado',
                'atendido'
            ])->default('pendiente');

            // cuándo fue llamado (para pantalla / historial)
            $table->timestamp('llamado_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turnos');
    }
};
