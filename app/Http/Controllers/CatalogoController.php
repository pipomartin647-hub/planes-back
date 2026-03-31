<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Catalogo;
use App\Http\Requests\CatalogoRequest;
use App\Models\UnidadOrganizativa;
use Illuminate\Support\Str;

class CatalogoController extends Controller
{
    /**
     * Devuelve los catálogos para Datatables.
     */
    public function index()
    {
        $user = Auth::user();

        // Nombres de tabla reales
        $catalogoTable = (new Catalogo)->getTable();              // ej: "catalogo" o "tb_catalogos"
        $unidadTable   = (new UnidadOrganizativa)->getTable();    // ej: "unidad_organizativa" o "tb_unidades"

        $query = Catalogo::with('unidadOrganizativa')
            ->whereNull("{$catalogoTable}.deleted_at");

        // Filtro por unidad (rol Responsable id_rol=2) — ajusta según tus reglas
        if ($user->roles->contains('id_rol', 2)) {
            $query->where("{$catalogoTable}.id_unidad", $user->id_unidad);
        }

        // Selección explícita (evita ambigüedad cuando DataTables agrega ordenamientos)
        $data = $query->select([
            "{$catalogoTable}.id_catalogo",
            "{$catalogoTable}.Nombre",
            "{$catalogoTable}.Codigo",
            "{$catalogoTable}.id_unidad",
            "{$catalogoTable}.Estado",
        ]);

        return DataTables::of($data)
            ->addIndexColumn()

            /* ------------------------------------------
               UNIDAD (Nombre)
               ---------------------------------------- */
            ->addColumn('unidad', function ($c) {
                return optional($c->unidadOrganizativa)->Nombre ?? 'No tiene';
            })

            ->filterColumn('unidad', function ($q, $keyword) {
                $q->whereHas('unidadOrganizativa', function ($qq) use ($keyword) {
                    $qq->where('Nombre', 'like', "%{$keyword}%");
                });
            })

            // Ordenar usando subconsulta (sin join)
            ->orderColumn('unidad', function ($q, $order) use ($unidadTable, $catalogoTable) {
                $q->orderBy(
                    UnidadOrganizativa::select('Nombre')
                        ->whereColumn("{$unidadTable}.id_unidad", "{$catalogoTable}.id_unidad"),
                    $order
                );
            })

            /* ------------------------------------------
               ACCIONES
               ---------------------------------------- */
            ->addColumn('action', function ($c) {
                return '<a class="btn btn-info btn-xs btn-datatable-catalogo" '
                    . 'id="' . $c->id_catalogo . '">'
                    . '<i class="fa fa-eye"></i> Detalles'
                    . '</a>';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Lista de datos auxiliares (unidades organizativas).
     */
    public function list()
    {
        $unidades = UnidadOrganizativa::select('id_unidad', 'Nombre')
            ->whereNull('deleted_at')
            ->get();

        return response()->json([
            'success'  => true,
            'unidades' => $unidades,
            'msg'      => trans('messages.listed'),
        ]);
    }

    /**
     * Detalle de un catálogo.
     */
    public function show(Request $r)
    {
        $c = Catalogo::with('unidadOrganizativa')
            ->findOrFail($r->id);

        $unidades = UnidadOrganizativa::select('id_unidad', 'Nombre')
            ->whereNull('deleted_at')
            ->get();

        return response()->json([
            'success'   => true,
            'data'      => $c,
            'unidades'  => $unidades,
            'msg'       => trans('messages.listed'),
        ]);
    }

    /**
     * Crea o actualiza un catálogo.
     */
    public function store(CatalogoRequest $r)
    {
        $user = Auth::user();

        if ($r->id_catalogo) {
            $c = Catalogo::findOrFail($r->id_catalogo);
            $msg = trans('messages.updated');
        } else {
            $c = new Catalogo();
            $c->CreatorIP        = $r->ip();
            $c->CreatorUserName  = $user->Usuario;
            $c->CreatorFullUserName = $user->Nombre;
            $msg = trans('messages.added');
        }

        $c->Nombre  = $r->Nombre;
        $c->Codigo  = $r->Codigo;
        $c->Estado  = $r->Estado;
        // ► siempre la misma unidad del usuario logueado
        $c->id_unidad = $user->id_unidad;
        // ◄

        $c->UpdaterIP       = $r->ip();
        $c->UpdaterUserName = $user->Usuario;
        $c->UpdaterFullUserName = $user->Nombre;
        $c->save();

        return response()->json([
            'success' => true,
            'data'    => $c,
            'msg'     => $msg
        ]);
    }

    /**
     * Soft-delete de un catálogo.
     */
    public function destroy(Request $r)
    {
        $c = Catalogo::findOrFail($r->id);

        $c->deleted_at          = Carbon::now();
        $c->DeleterUserName     = Auth::user()->Usuario;
        $c->DeleterFullUserName = Auth::user()->Nombre;
        $c->DeleterIP           = $r->ip();
        $c->Estado              = false;
        $c->Codigo              = $c->Codigo . '#' . Str::random(5);

        $c->save();

        return response()->json([
            'success' => true,
            'data'    => null,
            'msg'     => trans('messages.deleted'),
        ]);
    }
    public function porUnidad()
    {
        $usuario = Auth::user();
        $unidadId = $usuario->id_unidad;

        $catalogos = Catalogo::where('id_unidad', $unidadId)->get();

        return response()->json($catalogos);
    }
}
