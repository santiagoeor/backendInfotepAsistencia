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
        Schema::create('docente_dicta_asignaturas', function (Blueprint $table) {
            $table->id('cod');
            $table->integer('anio');
            $table->string('periodo');

            $table->unsignedBigInteger('iddoc');
            $table->foreign('iddoc')->references('id')->on('personas');

            $table->unsignedBigInteger('codasi');
            $table->foreign('codasi')->references('cod')->on('asignaturas');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docente_dicta_asignaturas');
    }
};