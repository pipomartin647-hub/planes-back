<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Carrera;
use App\Http\Requests\CarreraRequest;
use Illuminate\Support\Facades\Log;

class CarreraController extends Controller
{
    public function index(Request $request)
    {
        Log::info($request);
        $unidadAcademica = Auth::user()->UnidadAcademica;

        $carreras = Carrera::from('Carrera as Carrera')
            ->leftJoin('UnidadAcademica as ua', 'Carrera.UnidadAcademica', '=', 'ua.id')
            ->whereNull('Carrera.deleted_at')
            ->where('Carrera.id', '>', 1)
            ->where('ua.id', $unidadAcademica)
            ->select('Carrera.id', 'Carrera.Carrera', 'ua.UnidadAcademica');

        return Datatables::of($carreras)
            ->addIndexColumn()
            ->addColumn('action', function ($carrera) {
                return '<a class="btn btn-info btn-xs btn-datatable-Carrera" id="' . $carrera->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }



    public function list(Request $request)
    {
        $carreras = Carrera::with('unidadAcademica')->whereNull('deleted_at')->orderBy('id', 'asc')->get();

        $data = array(
            'success' => true,
            'data' => $carreras,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $carrera = Carrera::findOrFail($request->id);

        $data = array(
            'success' => true,
            'data' => $carrera,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function store(CarreraRequest $request)
    {
        if ($request->id) {
            $carrera = Carrera::findOrFail($request->id);
            $msg = trans('messages.updated');
        } else {
            $carrera = new Carrera();
            $carrera->CreatorUserName = Auth::user()->email;
            $carrera->CreatorFullUserName = Auth::user()->Persona;
            $carrera->CreatorIP = $request->ip();
            $msg = trans('messages.added');
        }

        $carrera->Carrera = strtoupper($request->Carrera);
        $carrera->UnidadAcademica = Auth::user()->UnidadAcademica;
        $carrera->UpdaterUserName = Auth::user()->email;
        $carrera->UpdaterFullUserName = Auth::user()->Persona;
        $carrera->UpdaterIP = $request->ip();
        $carrera->save();

        $result = array(
            'success' => true,
            'data' => $carrera,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $carrera = Carrera::where('id', $request->id)->first();
        $carrera->deleted_at = Carbon::now();
        $carrera->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }
}
