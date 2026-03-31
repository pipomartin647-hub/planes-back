<?php

namespace App\Http\Controllers;

//use App\Http\Requests\CreateInstRequest;

use App\Http\Requests\CreateDiagRequest;
use App\Http\Requests\PdfRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Emidb;
use App\Models\Alumno;
use App\Models\Carrera;
use App\Models\Coordinador;
use App\Models\Evaluador;
use App\Models\Idioma;
use App\Models\Institucion;
use App\Models\UnidadAcademica;
use Barryvdh\DomPDF\Facade\PDF;
// use Illuminate\Support\Facades\Log;


// Genera el código QR
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Encoder\QrCode;
use GuzzleHttp\Client;

class CreateDiagController extends Controller
{
    public function index()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.emi.edu.bo'; //poner url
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
        ];
        try {
            $response = $client3->request('GET', '/alumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $requisitos = collect($data['data'])->map(function ($item) {
            return (object)[
                'id' => $item['idAlumno'],
                'ci' => $item['CI'],
                'paterno' => $item['ApPaterno'],
                'materno' => $item['ApMaterno'],
                'nombre' => $item['Nombre'],
                'UnidadAcademica' => $item['idUnidadAcademica'],
            ];
        });

        return Datatables::of($requisitos)
            ->addIndexColumn()
            ->addColumn('action', function ($p) {
                return '<a class="btn btn-info btn-xs btn-datatable-CreateDiag" id="' . $p->ci .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }

    public function filtrado(Request $request)
    {
        $UnidadAcademica = Auth::user()->UnidadAcademica;
        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.emi.edu.bo'; //poner url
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
            'idUnidadAcademica' =>  $UnidadAcademica - 1,
            'CI' => $request->ci,
        ];

        try {
            $response = $client3->request('GET', '/alumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $requisitos = collect($data['data'])->map(function ($item) {
            return [
                'id' => $item['idAlumno'],
                'ci' => $item['CI'],
                'paterno' => $item['ApPaterno'],
                'materno' => $item['ApMaterno'],
                'nombre' => $item['Nombre'],
                'UnidadAcademica' => $item['idUnidadAcademica'] + 1,
            ];
        })->first();
        $instituciones = Institucion::select('id', 'Institucion')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->whereNull('deleted_at')
            ->get();
        $idiomas = Idioma::select('id', 'Idioma')
            ->whereNull('deleted_at')
            ->get();
        $evaluadores = Evaluador::select('id', 'Evaluador')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->whereNull('deleted_at')
            ->get();

        $carreras = Carrera::select('id', 'Carrera')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->where('id', '>', 1)
            ->whereNull('deleted_at')
            ->get();
        $unidadAcademica = UnidadAcademica::where('id',  $UnidadAcademica)->value('Alias');
        $gestion = date('Y'); // Obtener el año actual


        $data = array(
            'success' => true,
            'data' => $requisitos,
            'instituciones' => $instituciones,
            'evaluadores' => $evaluadores,
            'carreras' => $carreras,
            'unidadAcademica' => $unidadAcademica,
            'gestion' => $gestion,
            'idiomas' => $idiomas,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function list(Request $request)
    {
        $item = new Emidb();
        $objeto = null;

        // if (Auth::user()->rol != 1)
        //     $item = $item->where('id', '>', 1);

        $objeto = $item->orderBy('id', 'asc')->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'data' => $objeto,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $UnidadAcademica = Auth::user()->UnidadAcademica;
        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.emi.edu.bo'; //poner url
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
            'idUnidadAcademica' =>  $UnidadAcademica - 1,
            'CI' => $request->id,
        ];

        try {
            $response = $client3->request('GET', '/alumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $requisitos = collect($data['data'])->map(function ($item) {
            return [
                'id' => $item['idAlumno'],
                'ci' => $item['CI'],
                'paterno' => $item['ApPaterno'],
                'materno' => $item['ApMaterno'],
                'nombre' => $item['Nombre'],
                'UnidadAcademica' => $item['idUnidadAcademica'] + 1,
            ];
        })->first();

        $instituciones = Institucion::select('id', 'Institucion')
            ->whereNull('deleted_at')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->get();
        $idiomas = Idioma::select('id', 'Idioma')
            ->whereNull('deleted_at')
            ->get();
        $evaluadores = Evaluador::select('id', 'Evaluador')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->whereNull('deleted_at')
            ->get();

        $carreras = Carrera::select('id', 'Carrera')
            ->where('UnidadAcademica', $UnidadAcademica)
            ->where('id', '>', 1)
            ->whereNull('deleted_at')
            ->get();

        $unidadAcademica = UnidadAcademica::where('id', $UnidadAcademica)->value('Alias');
        $gestion = date('Y');
        $data = array(
            'success' => true,
            'data' => $requisitos,
            'instituciones' => $instituciones,
            'evaluadores' => $evaluadores,
            'carreras' => $carreras,
            'unidadAcademica' => $unidadAcademica,
            'gestion' => $gestion,
            'idiomas' => $idiomas,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }


    public function store(PdfRequest $request)
    {
        $gestionActual = date('Y');
        $unidadAcademica = $request->UnidadAcademica;

        $ultimoCite = Alumno::where('gestion', $gestionActual)
            ->where('UnidadAcademica', $unidadAcademica)
            ->get()
            ->max(function ($alumno) {
                return intval($alumno->cite);
            });

        $ultimoCite = is_null($ultimoCite) ? 1 : $ultimoCite + 1;

        $item = new Alumno();
        $item->CreatorUserName = Auth::user()->email;
        $item->CreatorFullUserName = Auth::user()->Persona;
        $item->CreatorIP = $request->ip();
        $msg = trans('messages.added');

        //unset($item->id);
        $item->cite = $ultimoCite;
        $item->Idioma = $request->Idioma;
        $item->Coordinador = Auth::user()->Coordinador;
        $item->Carrera = $request->Carera;
        $item->UnidadAcademica = $request->UnidadAcademica;
        $item->Evaluador = $request->evaluador;
        $item->gestion = $request->gestion;
        $item->motivo = $request->motivo;
        $item->pdf = $request->pdf;
        $item->nota_d = $request->nota_d;
        $item->nota_o = $request->nota_o;
        $item->ci = $request->ci;
        $item->paterno = $request->paterno;
        $item->materno = $request->materno;
        $item->nombre = $request->nombre;
        $item->UpdaterUserName = Auth::user()->email;
        $item->UpdaterFullUserName = Auth::user()->Persona;
        $item->UpdaterIP = $request->ip();
        $item->save();

        $result = array(
            'success' => true,
            'data' => $item,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $item = Emidb::where('id', $request->id)->first();
        $item->deleted_at = Carbon::now();
        // $item->DeleterUserName = Auth::user()->Persona;
        // $item->DeleterFullUserName = Auth::user()->Persona;
        // $item->DeleterIP =  $request->ip();
        $item->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }

    public function createcert(CreateDiagRequest $request)
    {
        $renderer = new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd());
        $writer = new Writer($renderer);
        // Genera un nombre único para el archivo PDF.
        $pdfName = 'alumnos_report_diagnostico_' . $request->id . '.pdf';
        $pdfPath = public_path('storage/temp/' . $pdfName);
        // Genera el código QR con el URL del PDF.

        $qrCodeString = $writer->writeString(' https://4fc1-200-105-171-124.ngrok-free.app/storage/temp/' . $pdfName);

        $gestionActual = date('Y');
        $ultimoCite = Alumno::where('gestion', $gestionActual)
            ->get()
            ->max(function ($alumno) {
                return intval($alumno->cite);
            });
        $Institucion = Institucion::where('id', $request->Instituto)->value('Institucion');
        $Idioma = Idioma::where('id', $request->Idioma)
            ->select('id', 'Idioma', 'A1', 'A2', 'B1', 'B2', 'C1', 'C2')
            ->first();
        $UnidadAcademica = UnidadAcademica::select('Alias', 'Sigla')
            ->where('id', $request->UnidadAcademica)
            ->first();
        $alumos = $request->all();

        unset($alumos['id']);
        $alumos['id'] = $ultimoCite;

        $coordinador = Coordinador::where('id', Auth::user()->Coordinador)->value('Coordinador');

        $pdf = PDF::loadView('certificados.reportdinSUP', compact('qrCodeString', 'coordinador', 'alumos', 'Institucion', 'UnidadAcademica', 'coordinador', 'Idioma'));
        $pdf->save($pdfPath);

        return response()->json(['pdf_url' => url('storage/temp/' . $pdfName)]);
    }
}
