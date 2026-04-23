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
        Schema::create('carga_docentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carga_id')->constrained('carga');
            $table->foreignId('docente_id')->constrained('users');
            $table->timestamps();
            
            $table->unique(['carga_id', 'docente_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carga_docentes');
    }
};
