<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Alumno;
use App\Http\Requests\AlumnoRequest;
use App\Models\Carrera;
use App\Models\Coordinador;
use App\Models\Evaluador;
use App\Models\Idioma;
use App\Models\Institucion;
use App\Models\RelacionCarrera;
use App\Models\UnidadAcademica;
use Barryvdh\DomPDF\Facade\PDF;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

// Genera el código QR
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Encoder\QrCode;

//agent
use Jenssegers\Agent\Agent;
use Hisorange\BrowserDetect\Parser as Browser;

class AlumnoController extends Controller
{
    public function index()
    {
        $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
        if (Auth::user()->Rol == 3) {
            $alumnos = Alumno::select('id', 'nombre', 'Idioma', 'paterno', 'materno', 'ci', 'no_factura', 'motivo', 'nota_d', 'nota_o', 'pdf', 'observ', 'nivel', 'gestion', 'UnidadAcademica', 'Institucion', 'Carrera', 'cite', 'Evaluador', 'Coordinador', 'id_anterior', 'motivo_anterior', 'creado_anterior', 'created_at')
                ->with('carrera')
                ->whereIn('Carrera', $relacioncarreraIds)
                ->where('UnidadAcademica', Auth::user()->UnidadAcademica)
                ->whereNull('deleted_at')
                ->orderBy('id');
        } elseif (Auth::user()->Rol == 4) {
            $alumnos = Alumno::select('id', 'nombre', 'Idioma', 'paterno', 'materno', 'ci', 'no_factura', 'motivo', 'nota_d', 'nota_o', 'pdf', 'observ', 'nivel', 'gestion', 'UnidadAcademica', 'Institucion', 'Carrera', 'cite', 'Evaluador', 'Coordinador', 'id_anterior', 'motivo_anterior', 'creado_anterior', 'created_at')
                ->with('carrera')
                ->where('Carrera', Auth::user()->Carrera)
                ->where('UnidadAcademica', Auth::user()->UnidadAcademica)
                ->whereNull('deleted_at')
                ->orderBy('id');
        } else {
            $alumnos = Alumno::select('id', 'nombre', 'Idioma', 'paterno', 'materno', 'ci', 'no_factura', 'motivo', 'nota_d', 'nota_o', 'pdf', 'observ', 'nivel', 'gestion', 'UnidadAcademica', 'Institucion', 'Carrera', 'cite', 'Evaluador', 'Coordinador', 'id_anterior', 'motivo_anterior', 'creado_anterior', 'created_at')
                ->with('carrera')
                ->where('UnidadAcademica', Auth::user()->UnidadAcademica)
                ->whereNull('deleted_at')
                ->orderBy('id');
        }

        return Datatables::of($alumnos)
            ->addIndexColumn()
            ->addColumn('action', function ($p) {
                return '<a class="btn btn-info btn-xs btn-datatable-Alumno" id="' . $p->id . '" ><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }


    public function list()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $instituciones = Institucion::select('id', 'Institucion')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();
        $evaluadores = Evaluador::select('id', 'Evaluador')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();
        $carreras = Carrera::select('id', 'Carrera')->where('UnidadAcademica', $unidadAcademica)->where('id', '>', 1)->whereNull('deleted_at')->get();
        $coordinadores = Coordinador::select('id', 'Coordinador')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'instituciones' => $instituciones,
            'evaluadores' => $evaluadores,
            'carreras' => $carreras,
            'coordinadores' => $coordinadores,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }


    public function show(Request $request)
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $item = Alumno::where('id', $request->id)->with('carrera', 'coordinador')->first();
        $instituciones = Institucion::select('id', 'Institucion')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();
        $evaluadores = Evaluador::select('id', 'Evaluador')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();
        $carreras = Carrera::select('id', 'Carrera')->where('UnidadAcademica', $unidadAcademica)->where('id', '>', 1)->whereNull('deleted_at')->get();
        $coordinadores = Coordinador::select('id', 'Coordinador')->where('UnidadAcademica', $unidadAcademica)->whereNull('deleted_at')->get();
        $data = array(
            'success' => true,
            'instituciones' => $instituciones,
            'evaluadores' => $evaluadores,
            'carreras' => $carreras,
            'coordinadores' => $coordinadores,
            'data' => $item,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }



    public function store(AlumnoRequest $request)
    {
        if ($request->id) {
            $item = Alumno::findOrFail($request->id);
            $msg = trans('messages.updated');
        } else {
            $item = new Alumno();
            $item->CreatorUserName = Auth::user()->email;
            $item->CreatorFullUserName = Auth::user()->Persona;
            $item->CreatorIP = $request->ip();
            $msg = trans('messages.added');
        }
        $item->Idioma = $request->Idioma;
        $item->cite = $request->cite;
        $item->observ = $request->observ;
        $item->no_factura = $request->no_factura;
        $item->Coordinador = $request->Coordinador;
        $item->Carrera = $request->Carrera;

        // Aquí es donde verificamos si UnidadAcademica está vacío
        if (empty($request->UnidadAcademica)) {
            $item->UnidadAcademica = Auth::user()->UnidadAcademica;
        } else {
            $item->UnidadAcademica = $request->UnidadAcademica;
        }

        $item->Institucion = $request->Institucion;
        $item->gestion = $request->gestion;
        $item->motivo = $request->motivo;
        $item->pdf = $request->pdf;
        $item->nota_d = $request->nota_d;
        $item->nota_o = $request->nota_o;
        $item->Evaluador = $request->Evaluador;
        $item->nivel = $request->nivel;
        $item->ci = $request->ci;
        $item->paterno = $request->paterno;
        $item->materno = $request->materno;
        $item->nombre = $request->nombre;
        $item->id_anterior = $request->id_anterior;
        $item->motivo_anterior = $request->motivo_anterior;
        $item->creado_anterior = $request->creado_anterior;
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
        $item = Alumno::where('id', $request->id)->first();
        $item->deleted_at = Carbon::now();
        $item->DeleterUserName = Auth::user()->Persona;
        $item->DeleterFullUserName = Auth::user()->Persona;
        $item->DeleterIP =  $request->ip();
        $item->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }


    public function watch(Request $request)
    {
        $renderer = new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd());
        $writer = new Writer($renderer);

        $alumos   = Alumno::findOrFail($request->id);
        $Institucion = Institucion::where('id', $alumos->Institucion)->value('Institucion');
        $Carrera = Carrera::where('id', $alumos->Carrera)->value('Carrera');
        $UnidadAcademica = UnidadAcademica::select('Alias', 'Sigla')
            ->where('id', $alumos->UnidadAcademica)
            ->first();
        $Idioma = Idioma::where('id', $request->Idioma)
            ->select('id', 'Idioma', 'A1', 'A2', 'B1', 'B2', 'C1', 'C2')
            ->first();
        $coordinar = Coordinador::where('id', $alumos->Coordinador)->first();

        // Genera un nombre único para el archivo PDF.
        $pdfName = 'alumnos_report_' . $request->id . '.pdf';
        $pdfPath = public_path('storage/temp/' . $pdfName);
        // Genera el código QR con el URL del PDF.

        $qrCodeString = $writer->writeString('https://4fc1-200-105-171-124.ngrok-free.app/storage/temp/' . $pdfName);

        if ($request->motivo == 'Convenio') {
            $pdf = PDF::loadView('certificados.reportPDF', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        } elseif ($request->motivo == 'Programa') {
            $pdf = PDF::loadView('certificados.reportprog', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        } elseif ($request->motivo == 'Diagnostico') {
            $pdf = PDF::loadView('certificados.reportSUP', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        } elseif ($request->motivo == 'Diag_Conv') {
            $pdf = PDF::loadView('certificados.reportIdiag', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        } elseif ($request->motivo == 'Revalidacion') {
            $pdf = PDF::loadView('certificados.reportconv', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        } elseif ($request->motivo == 'Supletorio') {
            $pdf = PDF::loadView('certificados.reportsupletorio', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinar', 'alumos', 'Institucion', 'UnidadAcademica'));
        }

        $pdf->save($pdfPath);


        return response()->json(['pdf_url' => url('storage/temp/' . $pdfName)]);
    }
}
