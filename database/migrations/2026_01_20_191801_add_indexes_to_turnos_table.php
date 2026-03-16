<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->index('tipo');
            $table->index('estado');
            $table->index(['tipo', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropIndex(['tipo']);
            $table->dropIndex(['estado']);
            $table->dropIndex(['tipo', 'estado']);
        });
    }
};
