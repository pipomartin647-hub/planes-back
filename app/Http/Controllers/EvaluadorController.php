<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Evaluador;
use App\Http\Requests\EvaluadorRequest;

class EvaluadorController extends Controller
{
    public function index()
    {
        $unidadAcademica = Auth::user()->UnidadAcademica;

        $evaluadores = Evaluador::select('id', 'Evaluador', 'Cedula', 'Celular', 'UnidadAcademica')
            ->whereNull('deleted_at')
            ->where('UnidadAcademica', $unidadAcademica);

        return Datatables::of($evaluadores)
            ->addIndexColumn()
            ->addColumn('action', function ($evaluador) {
                return '<a class="btn btn-info btn-xs btn-datatable-Evaluador" id="' . $evaluador->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }
    public function list(Request $request)
    {
        $evaluadores = Evaluador::orderBy('id', 'asc')->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'data' => $evaluadores,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $evaluador = Evaluador::findOrFail($request->id);
        $data = array(
            'success' => true,
            'data' => $evaluador,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function store(EvaluadorRequest $request)
    {
        if ($request->id) {
            $evaluador = Evaluador::findOrFail($request->id);
            $msg = trans('messages.updated');
        } else {
            $evaluador = new Evaluador();
            $evaluador->CreatorUserName = Auth::user()->email;
            $evaluador->CreatorFullUserName = Auth::user()->Persona;
            $evaluador->CreatorIP = $request->ip();
            $msg = trans('messages.added');
        }

        $evaluador->Evaluador = $request->Evaluador;
        $evaluador->Cedula = $request->Cedula;
        $evaluador->Celular = $request->Celular;
        $evaluador->UnidadAcademica = Auth::user()->UnidadAcademica;
        $evaluador->UpdaterUserName = Auth::user()->email;
        $evaluador->UpdaterFullUserName = Auth::user()->Persona;
        $evaluador->UpdaterIP = $request->ip();
        $evaluador->save();

        $result = array(
            'success' => true,
            'data' => $evaluador,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $evaluador = Evaluador::where('id', $request->id)->first();
        $evaluador->deleted_at = Carbon::now();
        $evaluador->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }
}
