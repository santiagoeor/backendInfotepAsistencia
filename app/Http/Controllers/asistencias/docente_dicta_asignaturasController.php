<?php

namespace App\Http\Controllers\asistencias;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class docente_dicta_asignaturasController extends Controller
{

    public function index()
    {
        $guia_turistico = guias_turisticos::with('userGuia', 'redesGuia')
            ->orderBy('calificacion_promedio', 'desc')
            ->get();

        return response()->json($guia_turistico);
    }
}
