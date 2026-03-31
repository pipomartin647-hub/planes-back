<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ConCertExport;
use App\Exports\SinCertExport;
use App\Http\Requests\ExportRequest;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\Emidb;
use App\Models\RelacionCarrera;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\PDF;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{


    public function list()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;
        if (Auth::user()->Rol == 2) {
            $carreras = Carrera::where('id', '>', 1)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id', 'asc')
                ->whereNull('deleted_at')
                ->get();
        } else {
            $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
            $carreras = Carrera::whereIn('id', $relacioncarreraIds)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id', 'asc')
                ->whereNull('deleted_at')
                ->get();
        }
        $data = array(
            'success' => true,
            'data' => $carreras,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }


    public function exportfaltantes()
    {
        try {

            $excelFile = Excel::download(new SinCertExport, 'alumnos.xlsx');
            return $excelFile;
        } catch (\Exception $e) {
            Log::error('Error en exportfaltantes: ' . $e->getMessage());
            return response()->json(['error' => 'Ocurrió un error al exportar los datos.'], 500);
        }
    }
    public function exportcertificados()
    {
        try {

            $excelFile = Excel::download(new ConCertExport, 'alumnos.xlsx');
            return $excelFile;
        } catch (\Exception $e) {
            Log::error('Error en exportfaltantes: ' . $e->getMessage());
            return response()->json(['error' => 'Ocurrió un error al exportar los datos.'], 500);
        }
    }
    public function exportpdfcertificados(Request $request)
    {
        $item1 = $request->input('item1');
        $item2 = $request->input('item2');
        $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $carrera = Auth::user()->Carrera;

        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.net.emi.edu.bo'; //poner url
        $client3 = new Client([
            'base_uri' => $url_saga,
            'timeout'  => 10.0,
            'verify' => true,
            'headers' =>  [
                'Authorization' => $accessToken,
                'Content-Type' => 'application/json',
                'Accept-Encoding' => 'gzip, deflate, br',
            ]
        ]);
        $parametros = [
            'idUnidadAcademica' =>  $unidadAcademica - 1,
            'Gestion' => date('Y'),
            'Descripcion' => $item2,
            'idEspecialidad' => 9,
        ];
        try {
            $response = $client3->request('GET', '/cursosAlumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $alumnos_nuevos = collect($data['data'])->map(function ($item) {
            return (object)[
                'CI' => $item['CI'],
            ];
        });

        $CI_nuevos = $alumnos_nuevos->pluck('CI');

        if (Auth::user()->Rol == 3) {
            $alumnos = Alumno::with(['carrera'])
                ->whereIn('Carrera', $relacioncarreraIds)
                ->whereIn('ci', $CI_nuevos)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        } elseif (Auth::user()->Rol == 4) {
            $alumnos = Alumno::where('UnidadAcademica', $unidadAcademica)
                ->whereIn('ci', $CI_nuevos)
                ->where('Carrera', $carrera)
                ->orderBy('id')
                ->get();
        } else {
            $alumnos = Alumno::with(['carrera'])
                ->whereIn('ci', $CI_nuevos)
                ->where('Carrera', $item1)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        }


        $pdf = PDF::loadView('exports.pdfcon', compact('alumnos'));
        $pdfPath = public_path('alumnos_report.pdf');
        $pdf->save($pdfPath);

        return response()->json(['pdf_url' => url('alumnos_report.pdf')]);
    }
    public function exportpdffaltantes(Request $request)
    {
        $item1 = $request->input('item1');
        $item2 = $request->input('item2');
        $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $carrera = Auth::user()->Carrera;

        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.net.emi.edu.bo'; //poner url
        $client3 = new Client([
            'base_uri' => $url_saga,
            'timeout'  => 10.0,
            'verify' => true,
            'headers' =>  [
                'Authorization' => $accessToken,
                'Content-Type' => 'application/json',
                'Accept-Encoding' => 'gzip, deflate, br',
            ]
        ]);
        $parametros = [
            'idUnidadAcademica' =>  $unidadAcademica - 1,
            'Gestion' => date('Y'),
            'Descripcion' => $item2,
            'idEspecialidad' => 9,
        ];
        try {
            $response = $client3->request('GET', '/cursosAlumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $alumnos_nuevos = collect($data['data'])->map(function ($item) {
            return (object)[
                'ApPaterno' => $item['ApPaterno'],
                'ApMaterno' => $item['ApMaterno'],
                'Nombre' => $item['Nombre'],
                'CI' => $item['CI'],
                'Especialidad' => $item['Especialidad'],
            ];
        });

        $CI_nuevos = $alumnos_nuevos->pluck('CI');

        if (Auth::user()->Rol == 3) {
            $alumnos = Alumno::with(['carrera'])
                ->whereIn('Carrera', $relacioncarreraIds)
                ->whereIn('ci', $CI_nuevos)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        } elseif (Auth::user()->Rol == 4) {
            $alumnos = Alumno::where('UnidadAcademica', $unidadAcademica)
                ->whereIn('ci', $CI_nuevos)
                ->where('Carrera', $carrera)
                ->orderBy('id')
                ->get();
        } else {
            $alumnos = Alumno::with(['carrera'])
                ->whereIn('ci', $CI_nuevos)
                ->where('Carrera', $item1)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        }


        $CI_alumnos = Alumno::pluck('ci');

        $alumnos_nuevos_filtrados = $alumnos_nuevos->whereIn('CI', $CI_alumnos);

        $pdf = PDF::loadView('exports.pdfsin', compact('alumnos_nuevos_filtrados'));
        $pdfPath = public_path('alumnos_report.pdf');
        $pdf->save($pdfPath);

        return response()->json(['pdf_url' => url('alumnos_report.pdf')]);
    }
}
