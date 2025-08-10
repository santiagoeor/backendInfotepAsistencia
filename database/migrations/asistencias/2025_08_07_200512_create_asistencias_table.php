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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id('nun');
            $table->integer('asistio');
            $table->integer('excusa');
            $table->date('fecha');
            $table->time('horario');
            $table->string('anio', 50);
            $table->string('periodo', 6);
            $table->string('aula', 45);
            $table->string('observacion', 60);

            $table->unsignedBigInteger('iddoc');
            $table->foreign('iddoc')->references('id')->on('personas');

            $table->unsignedBigInteger('idest');
            $table->foreign('idest')->references('id')->on('personas');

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
        Schema::dropIfExists('asistencias');
    }
};