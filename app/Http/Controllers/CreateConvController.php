<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateConvRequest;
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

// Genera el código QR
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Encoder\QrCode;

class CreateConvController extends Controller
{

    public function index()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;

        $emidbs = Alumno::select('id', 'nombre', 'Idioma', 'paterno', 'materno', 'ci', 'no_factura', 'motivo', 'nota_d', 'nota_o', 'pdf', 'observ', 'nivel', 'gestion', 'UnidadAcademica', 'Institucion', 'Carrera', 'cite', 'Evaluador', 'Coordinador', 'id_anterior', 'motivo_anterior', 'creado_anterior', 'created_at')
            ->with('carrera')
            ->whereNull('deleted_at')
            ->where('UnidadAcademica', $unidadAcademica)
            ->orderBy('id');

        return Datatables::of($emidbs)
            ->addIndexColumn()
            ->addColumn('action', function ($p) {
                return '<a class="btn btn-info btn-xs btn-datatable-CreateConv" id="' . $p->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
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

        $unidadAcademica = Auth::user()->UnidadAcademica;
        $item = Alumno::findOrFail($request->id);

        $instituciones = Institucion::where('id', $item->Institucion)
            ->where('UnidadAcademica', $unidadAcademica)
            ->value('Institucion');
        $idiomas = Idioma::where('id',  $item->Idioma)
            ->whereNull('deleted_at')
            ->value('Idioma');

        $evaluadores = Evaluador::where('id', $item->Evaluador)
            ->where('UnidadAcademica', $unidadAcademica)
            ->value('Evaluador');

        $carrera = Carrera::where('id', $item->Carrera)
            ->where('UnidadAcademica', $unidadAcademica)
            ->value('Carrera');
        $nota_d = $item->nota_d;
        $nota_o = $item->nota_o;
        $notaTotal = round(($nota_o * 0.25) + ($nota_d * 0.75), 2);
        $unidadAcademica = UnidadAcademica::where('id', $item->UnidadAcademica)->value('Alias');
        $gestion = date('Y'); // Obtener el año actual
        $data = array(
            'success' => true,
            'data' => $item,
            'instituciones' => $instituciones,
            'evaluadores' => $evaluadores,
            'notaTotal' => $notaTotal,
            'carrera' => $carrera,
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
        $ultimoCite = Alumno::where('gestion', $gestionActual)
            ->get()
            ->max(function ($alumno) {
                return intval($alumno->cite);
            }) + 1;

        $item = new Alumno();
        $item->CreatorUserName = Auth::user()->email;
        $item->CreatorFullUserName = Auth::user()->Persona;
        $item->CreatorIP = $request->ip();
        $msg = trans('messages.added');

        //unset($item->id);
        $item->cite = $ultimoCite;
        $item->Idioma = $request->Idioma;
        $item->Coordinador = Auth::user()->Coordinador;
        $item->Carrera = $request->Carrera;
        $item->UnidadAcademica = $request->UnidadAcademica;
        $item->Institucion = $request->Institucion;
        $item->gestion = $request->gestion;
        $item->motivo = "Revalidacion";
        $item->pdf = $request->pdf;
        $item->nota_d = $request->notacomp;
        $item->nota_o = $request->notaoral;
        $item->Evaluador = $request->Evaluador;
        $item->nivel = $request->nivel;
        $item->ci = $request->ci;
        $item->paterno = $request->paterno;
        $item->materno = $request->materno;
        $item->nombre = $request->nombre;
        $item->id_anterior = $request->id;
        $item->motivo_anterior = $request->motivo;
        $item->creado_anterior = $request->created_at;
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

    public function createcert(CreateConvRequest $request)
    {
        $renderer = new ImageRenderer(new RendererStyle(200), new SvgImageBackEnd());
        $writer = new Writer($renderer);
        // Genera un nombre único para el archivo PDF.
        $pdfName = 'alumnos_report_revalidado_' . $request->id . '.pdf';
        $pdfPath = public_path('storage/temp/' . $pdfName);
        // Genera el código QR con el URL del PDF.

        $qrCodeString = $writer->writeString(' https://4fc1-200-105-171-124.ngrok-free.app/storage/temp/' . $pdfName);

        $gestionActual = date('Y');
        $ultimoCite = Alumno::where('gestion', $gestionActual)
            ->get()
            ->max(function ($alumno) {
                return intval($alumno->cite);
            });
        $Institucion = Institucion::where('id', $request->instituto_id)->value('Institucion');
        $Carrera = Carrera::where('id', $request->Carrera)->value('Carrera');
        $Idioma = Idioma::where('id', $request->Idioma)
            ->select('id', 'Idioma', 'A1', 'A2', 'B1', 'B2', 'C1', 'C2')
            ->first();
        $UnidadAcademica = UnidadAcademica::select('Alias', 'Sigla')
            ->where('id', $request->UnidadAcademica)
            ->first();
        $alumos = $request->all();

        $alumos['id_anterior'] = $ultimoCite;

        $coordinador = Coordinador::where('id', Auth::user()->Coordinador)->value('Coordinador');


        $pdf = PDF::loadView('certificados.reportdinconv', compact('qrCodeString', 'Idioma', 'Carrera', 'coordinador', 'alumos', 'Institucion', 'UnidadAcademica'));
        $pdf->save($pdfPath);

        return response()->json(['pdf_url' => url('storage/temp/' . $pdfName)]);
    }
}
