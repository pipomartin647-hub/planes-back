<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Idioma;
use App\Http\Requests\IdiomaRequest;

class IdiomaController extends Controller
{
    public function index()
    {
        $idiomas = Idioma::select('id', 'Idioma', 'A1', 'A2', 'B1', 'B2', 'C1', 'C2')
            ->whereNull('deleted_at');

        return Datatables::of($idiomas)
            ->addIndexColumn()
            ->addColumn('action', function ($idioma) {
                return '<a class="btn btn-info btn-xs btn-datatable-Idioma" id="' . $idioma->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }

    public function list(Request $request)
    {
        $idiomas = Idioma::orderBy('id', 'asc')->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'data' => $idiomas,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $idioma = Idioma::findOrFail($request->id);
        $data = array(
            'success' => true,
            'data' => $idioma,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function store(IdiomaRequest $request)
    {
        if ($request->id) {
            $idioma = Idioma::findOrFail($request->id);
            $msg = trans('messages.updated');
        } else {
            $idioma = new Idioma();
            $idioma->CreatorUserName = Auth::user()->email;
            $idioma->CreatorFullUserName = Auth::user()->Persona;
            $idioma->CreatorIP = $request->ip();
            $msg = trans('messages.added');
        }

        $idioma->Idioma = $request->Idioma;
        $idioma->A1 = $request->A1;
        $idioma->A2 = $request->A2;
        $idioma->B1 = $request->B1;
        $idioma->B2 = $request->B2;
        $idioma->C1 = $request->C1;
        $idioma->C2 = $request->C2;
        $idioma->UpdaterUserName = Auth::user()->email;
        $idioma->UpdaterFullUserName = Auth::user()->Persona;
        $idioma->UpdaterIP = $request->ip();
        $idioma->save();

        $result = array(
            'success' => true,
            'data' => $idioma,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $idioma = Idioma::where('id', $request->id)->first();
        $idioma->deleted_at = Carbon::now();
        $idioma->save();
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        );

        return response()->json($result);
    }
}
