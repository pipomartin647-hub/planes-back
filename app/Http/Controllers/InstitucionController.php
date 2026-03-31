<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Institucion;
use App\Http\Requests\InstitucionRequest;

class InstitucionController extends Controller
{
    public function index()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;

        $instituciones = Institucion::select('id', 'Institucion', 'Responsable', 'Correo', 'Celular', 'Direccion', 'UnidadAcademica')
            ->whereNull('deleted_at')
            ->where('UnidadAcademica', $unidadAcademica);

        return Datatables::of($instituciones)
            ->addIndexColumn()
            ->addColumn('action', function ($institucion) {
                return '<a class="btn btn-info btn-xs btn-datatable-Institucion" id="' . $institucion->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }

    public function list(Request $request)
    {
        $instituciones = Institucion::orderBy('id', 'asc')->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'data' => $instituciones,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $institucion = Institucion::findOrFail($request->id);
        $data = array(
            'success' => true,
            'data' => $institucion,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function store(InstitucionRequest $request)
    {
        if ($request->id) {
            $institucion = Institucion::findOrFail($request->id);
            $msg = trans('messages.updated');
        } else {
            $institucion = new Institucion();
            $institucion->CreatorUserName = Auth::user()->email;
            $institucion->CreatorFullUserName = Auth::user()->Persona;
            $institucion->CreatorIP = $request->ip();
            $msg = trans('messages.added');
        }

        $institucion->Institucion = $request->Institucion;
        $institucion->Responsable = $request->Responsable;
        $institucion->Correo = $request->Correo;
        $institucion->Celular = $request->Celular;
        $institucion->Direccion = $request->Direccion;
        $institucion->UnidadAcademica = Auth::user()->UnidadAcademica;
        $institucion->UpdaterUserName = Auth::user()->email;
        $institucion->UpdaterFullUserName = Auth::user()->Persona;
        $institucion->UpdaterIP = $request->ip();
        $institucion->save();

        $result = array(
            'success' => true,
            'data' => $institucion,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $institucion = Institucion::where('id', $request->id)->first();
        $institucion->deleted_at = Carbon::now();
        $institucion->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }
    public function getInstitutosConvenio()
    {
        $institutosConvenio = Institucion::all();
        return response()->json(['success' => true, 'data' => $institutosConvenio]);
    }
}
