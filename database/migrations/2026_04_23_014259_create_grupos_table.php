<?php

use App\Models\Grupo;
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
        Schema::create('grupos', function (Blueprint $table) {
        $table->id();
        $table->unsignedTinyInteger('grado');
        $table->string('letra', 1);         
        $table->foreignId('carrera_id')->constrained('carreras')->restrictOnDelete();
        $table->timestamps();

        $table->unique(['grado', 'letra', 'carrera_id']); // no puede repetirse 3°B en la misma carrera
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
