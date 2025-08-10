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
        Schema::create('persona_ve_asignaturas', function (Blueprint $table) {
            $table->id('num');
            $table->integer('anio');
            $table->string('periodo', 6);

            $table->unsignedBigInteger('codasig');
            $table->foreign('codasig')->references('cod')->on('asignaturas');

            $table->unsignedBigInteger('idest');
            $table->foreign('idest')->references('id')->on('personas');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persona_ve_asignaturas');
    }
};