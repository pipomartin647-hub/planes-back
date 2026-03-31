<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\UnidadOrganizativa;
use App\Http\Requests\UnidadOrganizativaRequest;

class UnidadOrganizativaController extends Controller
{
    /**
     * Devuelve el listado para DataTables.
     */
    public function index()
    {
        $query = UnidadOrganizativa::whereNull('deleted_at');

        $data = $query->select([
            'id_unidad',
            'Nombre',
            'Codigo',
            'Estado',
        ]);

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($u) {
                return '<button type="button" class="btn btn-info btn-xs btn-datatable-UnidadOrganizativa" data-id="' . $u->id_unidad . '">
                        <i class="fa fa-eye"></i> Detalles
                    </button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    /**
     * Listado simple para select2, etc.
     */
    public function list()
    {
        $unis = UnidadOrganizativa::select('id_unidad', 'Nombre')
            ->whereNull('deleted_at')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $unis,
            'msg'     => trans('messages.listed'),
        ]);
    }

    /**
     * Muestra los datos de una unidad organizativa.
     */
    public function show(Request $request)
    {
        $u = UnidadOrganizativa::findOrFail($request->id);

        return response()->json([
            'success' => true,
            'data'    => $u,
            'msg'     => trans('messages.listed'),
        ]);
    }

    /**
     * Crea o actualiza una unidad organizativa.
     */
    public function store(UnidadOrganizativaRequest $r)
    {
        if ($r->id_unidad) {
            $u   = UnidadOrganizativa::findOrFail($r->id_unidad);
            $msg = trans('messages.updated');
        } else {
            $u   = new UnidadOrganizativa();
            $u->CreatorIP           = $r->ip();
            $u->CreatorUserName     = Auth::user()->Usuario;
            $u->CreatorFullUserName = Auth::user()->Nombre;
            $msg = trans('messages.added');
        }

        // Asignar campos
        $u->Nombre               = $r->Nombre;
        $u->Codigo               = $r->Codigo;
        $u->Estado               = $r->Estado;
        $u->UpdaterIP            = $r->ip();
        $u->UpdaterUserName      = Auth::user()->Usuario;
        $u->UpdaterFullUserName  = Auth::user()->Nombre;
        $u->save();

        return response()->json([
            'success' => true,
            'data'    => $u,
            'msg'     => $msg,
        ]);
    }

    /**
     * “Borra” (soft delete) una unidad organizativa.
     */
    public function destroy(Request $r)
    {
        $u = UnidadOrganizativa::findOrFail($r->id);

        $u->deleted_at            = Carbon::now();
        $u->DeleterIP             = $r->ip();
        $u->DeleterUserName       = Auth::user()->Usuario;
        $u->DeleterFullUserName   = Auth::user()->Nombre;
        $u->Estado                = false;
        $u->save();

        return response()->json([
            'success' => true,
            'data'    => null,
            'msg'     => trans('messages.deleted'),
        ]);
    }
    public function getCatalogos($idUnidad)
    {
        $unidad = UnidadOrganizativa::findOrFail($idUnidad);
        $catalogos = $unidad->catalogos()->get();

        return response()->json([
            'success' => true,
            'data' => $catalogos
        ]);
    }
}
