<?php

namespace App\Http\Controllers\asistencias;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\sysasistencias\asistencias;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class asistenciasController extends Controller
{

    public function getTotalNumberAsists()
    {
        $totalFailures = asistencias::where('asistio', '=', 0)
            ->count();

        $totalExcuses = asistencias::where('excusa', '=', 1)
            ->count();

        $totalAssist = asistencias::where('asistio', '=', 1)
            ->count();

        return response()->json([
            "totalNumberOfFailures" => $totalFailures,
            "totalOfExcuses" => $totalExcuses,
            "totalAssists" => $totalAssist
        ]);
    }


    public function listAssists()
    {
        $asistencias = DB::select('SELECT a.fecha, a.horario, a.periodo, a.aula, p_doc.nombre AS profesor, p_est.nombre AS estudiante, 
	            asing.nombre, a.excusa, a.asistio
	            FROM asistencias AS a
                INNER JOIN personas AS p_doc ON a.iddoc = p_doc.id
                INNER JOIN personas AS p_est ON a.idest = p_est.id
                INNER JOIN asignaturas AS asing ON a.codasi = asing.cod');


        return response()->json([
            "data" => $asistencias
        ]);
    }

    public function studentsByProgramSubject(Request $request)
    {

        $codCarrera = $request->codCarrera;
        $idAsignatura = $request->idAsignatura;

        $asistenciasStudentsPrograms = DB::select('SELECT *
                FROM person_ve_asigna AS d
                INNER JOIN asignaturas AS a ON d.codasig = a.cod
                INNER JOIN personas AS p ON d.idest = p.id
                WHERE a.codcar = ? AND a.cod= ?', [$codCarrera,  $idAsignatura]);


        return response()->json([
            "data" => $asistenciasStudentsPrograms
        ]);
    }

    public function registerStudentAttendance(Request $request)
    {
        try {
            $request->validate([
                'asistio' => 'required|integer',
                'excusa' => 'required|integer',
                'fecha' => 'required|date',
                'horario' => 'required',
                'anio' => 'required|max:50',
                'periodo' => 'required|max:6',
                'aula' => 'required|max:45',
                'observacion' => 'required|max:60',
                'iddoc' => 'required|integer',
                'idest' => 'required|integer',
                'codasi' => 'required|integer',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $asistencia = new asistencias();
        $asistencia->asistio = $request->asistio;
        $asistencia->excusa = $request->excusa;
        $asistencia->fecha = $request->fecha;
        $asistencia->horario = $request->horario;
        $asistencia->anio = $request->anio;
        $asistencia->periodo = $request->periodo;
        $asistencia->aula = $request->aula;
        $asistencia->observacion = $request->observacion;
        $asistencia->iddoc = $request->iddoc;
        $asistencia->idest = $request->idest;
        $asistencia->codasi = $request->codasi;
        $asistencia->save();
        return response()->json([
            'msg' => 'Asistencia registrada',
            'data' => $asistencia
        ], 201);
    }

    public function getQrToken(Request $request)
    {
        $cedula = $request->cedulaStudent;
        $expires = now()->addMinutes(1)->timestamp;
        $data = [
            'user_id' => $cedula,
            'exp' => $expires,
        ];

        $json = json_encode($data);
        $signature = hash_hmac('sha256', $json, env('QR_SECRET_KEY'));

        return response()->json([
            'token' => base64_encode($json),
            'signature' => $signature
        ]);
    }

    public function escanear(Request $request)
    {
        $token = base64_decode($request->query('token'));
        $sig = $request->query('sig');

        if (hash_hmac('sha256', $token, env('QR_SECRET_KEY')) !== $sig) {
            return response()->json(['message' => 'Qr inválido o alterado',  'ok' => 0], 403);
        }

        $data = json_decode($token, true);

        if ($data['exp'] < now()->timestamp) {
            return response()->json(['message' => 'Qr Ha Expirado', 'ok' => 0], 403);
        }

        return response()->json(['message' => 'Asistencia registrada',  'ok' => 1]);
    }
}