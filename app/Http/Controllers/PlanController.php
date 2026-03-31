<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Plan;
use App\Models\TipoPlan;
use App\Models\UnidadOrganizativa;
use App\Models\Usuario;
use App\Models\Catalogo;
use Illuminate\Support\Str;
use App\Models\EstadoPlan;
use Illuminate\Support\Facades\File;
use App\Models\PlanCompletado;

class PlanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Nombres de tablas reales (seguro ante cambios)
        $planTable   = (new Plan)->getTable();                 // p.ej. "plan"
        $unidadTable = (new UnidadOrganizativa)->getTable();   // p.ej. "unidad_organizativa"
        $userTable   = (new Usuario)->getTable();              // p.ej. "usuario"
        $cataTable   = (new Catalogo)->getTable();             // p.ej. "catalogo"
        $estadoTable = (new EstadoPlan)->getTable();           // p.ej. "estado_plan"

        $query = Plan::with(['unidadOrganizativa', 'usuario', 'catalogo', 'estadoPlan'])
            ->whereNull("{$planTable}.deleted_at");

        // =======================================================
        // FILTRO POR ROL Y ESTADO
        // =======================================================
        if ($user->roles->contains('id_rol', 1)) {            // Admin
            $query->where("{$planTable}.id_unidad",   $user->id_unidad)
                ->where("{$planTable}.id_catalogo", $user->id_catalogo)
                ->whereIn("{$planTable}.id_estado", [1, 2, 3, 4]);
        } elseif ($user->roles->contains('id_rol', 2)) {      // Responsable
            $query->where("{$planTable}.id_unidad",   $user->id_unidad)
                ->whereIn("{$planTable}.id_estado", [2, 3, 4, 5]);
        } elseif ($user->roles->contains('id_rol', 3)) {      // Verificador
            $query->whereIn("{$planTable}.id_estado", [6, 7, 8]);
        }


        // Campos base
        $data = $query->select([
            "{$planTable}.id_plan",
            "{$planTable}.Nombre",
            "{$planTable}.Ubicacion",
            "{$planTable}.motivo",
            "{$planTable}.descripcion",
            "{$planTable}.id_unidad",
            "{$planTable}.id_usuario",
            "{$planTable}.id_catalogo",
            "{$planTable}.id_estado",
            "{$planTable}.fecha_presentacion",
            "{$planTable}.ultima_modificacion",
        ]);

        return DataTables::of($data)
            ->addIndexColumn()

            /* ------------------------------------------
               FECHA PRESENTACIÓN
               ---------------------------------------- */
            ->addColumn('fecha_presentacion', function ($p) {
                return $p->fecha_presentacion
                    ? \Carbon\Carbon::parse($p->fecha_presentacion)->format('d/m/Y')
                    : 'No tiene';
            })

            /* ------------------------------------------
               ÚLTIMA MODIFICACIÓN
               ---------------------------------------- */
            ->addColumn('ultima_modificacion', function ($p) {
                return $p->ultima_modificacion
                    ? \Carbon\Carbon::parse($p->ultima_modificacion)->format('d/m/Y')
                    : 'No tiene';
            })

            /* ------------------------------------------
               UNIDAD (relación)
               ---------------------------------------- */
            ->addColumn('unidad', fn($p) => optional($p->unidadOrganizativa)->Nombre ?? 'No tiene')
            ->filterColumn('unidad', function ($q, $keyword) use ($unidadTable, $planTable) {
                $q->whereHas('unidadOrganizativa', function ($qq) use ($keyword) {
                    $qq->where('Nombre', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('unidad', function ($q, $order) use ($unidadTable, $planTable) {
                $q->orderBy(
                    UnidadOrganizativa::select('Nombre')
                        ->whereColumn("{$unidadTable}.id_unidad", "{$planTable}.id_unidad"),
                    $order
                );
            })

            /* ------------------------------------------
               USUARIO CREADOR
               ---------------------------------------- */
            ->addColumn('usuario_creador', fn($p) => optional($p->usuario)->Usuario ?? 'No tiene')
            ->filterColumn('usuario_creador', function ($q, $keyword) {
                $q->whereHas('usuario', fn($qq) => $qq->where('Usuario', 'like', "%{$keyword}%"));
            })
            ->orderColumn('usuario_creador', function ($q, $order) use ($userTable, $planTable) {
                $q->orderBy(
                    Usuario::select('Usuario')
                        ->whereColumn("{$userTable}.id_usuario", "{$planTable}.id_usuario"),
                    $order
                );
            })

            /* ------------------------------------------
               CATÁLOGO
               ---------------------------------------- */
            ->addColumn('catalogo', fn($p) => optional($p->catalogo)->Nombre ?? 'No tiene')
            ->filterColumn('catalogo', function ($q, $keyword) {
                $q->whereHas('catalogo', fn($qq) => $qq->where('Nombre', 'like', "%{$keyword}%"));
            })
            ->orderColumn('catalogo', function ($q, $order) use ($cataTable, $planTable) {
                $q->orderBy(
                    Catalogo::select('Nombre')
                        ->whereColumn("{$cataTable}.id_catalogo", "{$planTable}.id_catalogo"),
                    $order
                );
            })

            /* ------------------------------------------
               ESTADO
               ---------------------------------------- */
            ->addColumn('estado', fn($p) => optional($p->estadoPlan)->nombre_estado ?? 'No tiene')
            ->filterColumn('estado', function ($q, $keyword) {
                $q->whereHas('estadoPlan', fn($qq) => $qq->where('nombre_estado', 'like', "%{$keyword}%"));
            })
            ->orderColumn('estado', function ($q, $order) use ($estadoTable, $planTable) {
                $q->orderBy(
                    EstadoPlan::select('nombre_estado')
                        ->whereColumn("{$estadoTable}.id_estado", "{$planTable}.id_estado"),
                    $order
                );
            })

            /* ------------------------------------------
               BOTONES DE ACCIÓN
               ---------------------------------------- */
            ->addColumn('action', function ($p) use ($user) {
                $html = '<div class="d-flex justify-content-center gap-1">';

                // Reporte PDF (si existe archivo) visible a Responsable o Verificador
                if (($user->roles->contains('id_rol', 2) || $user->roles->contains('id_rol', 3)) && !empty($p->Ubicacion)) {
                    $url = asset("storage/{$p->Ubicacion}");
                    $html .= '<a class="btn btn-secondary btn-xs" href="' . $url . '" target="_blank" style="color:white;">
                                <i class="fa fa-file-pdf"></i> Reporte
                              </a>';
                }

                // Aprobar (Responsable o Verificador; estado < 9)
                if (($user->roles->contains('id_rol', 2) || $user->roles->contains('id_rol', 3)) && $p->id_estado < 9) {
                    $html .= '<button class="btn btn-success btn-xs btn-aprobar-plan" data-id="' . $p->id_plan . '">
                                <i class="fa fa-check"></i> Aprobar
                              </button>';
                }

                // Detalles: Verificador ve versión detallada
                if ($user->roles->contains('id_rol', 3)) {
                    $html .= '<button class="btn btn-info btn-xs btn-detalles-verificador" data-id="' . $p->id_plan . '">
                                <i class="fa fa-eye"></i> Detalles
                              </button>';
                } else {
                    $html .= '<button class="btn btn-info btn-xs btn-ver-evaluacion" data-id="' . $p->id_plan . '">
                                <i class="fa fa-eye"></i> Detalles
                              </button>';
                }

                $html .= '</div>';
                return $html;
            })

            ->rawColumns(['action'])
            ->make(true);
    }
    public function index2()
    {
        $user = Auth::user();

        // Nombres reales de tablas -> robusto ante cambios
        $planTable   = (new Plan)->getTable();                 // ej "plan"
        $unidadTable = (new UnidadOrganizativa)->getTable();   // ej "unidad_organizativa"
        $userTable   = (new Usuario)->getTable();              // ej "usuario"
        $cataTable   = (new Catalogo)->getTable();             // ej "catalogo"
        $estadoTable = (new EstadoPlan)->getTable();           // ej "estado_plan"

        $query = Plan::with(['unidadOrganizativa', 'usuario', 'catalogo', 'estadoPlan'])
            ->whereNull("{$planTable}.deleted_at");

        /* =========================================================
           FILTRO POR ROL Y ESTADO (ESPECIAL Planes Aprobados)
           ---------------------------------------------------------
           Admin: mismos filtros que usabas (1-4)
           Responsable: SOLO estados 6,7,8
           Verificador: SOLO estado 9
           ======================================================= */
        if ($user->roles->contains('id_rol', 1)) {            // Admin
            $query->where("{$planTable}.id_unidad",   $user->id_unidad)
                ->where("{$planTable}.id_catalogo", $user->id_catalogo)
                ->whereIn("{$planTable}.id_estado", [1, 2, 3, 4]);
        } elseif ($user->roles->contains('id_rol', 2)) {      // Responsable
            $query->where("{$planTable}.id_unidad",   $user->id_unidad)
                ->whereIn("{$planTable}.id_estado", [6, 7, 8]);
        } elseif ($user->roles->contains('id_rol', 3)) {      // Verificador
            $query->whereIn("{$planTable}.id_estado", [9]);
        }

        // NO orden base fija; DataTables enviará orden. (Si quieres fallback, ver nota.)
        // $query->orderByDesc("{$planTable}.id_plan");

        $data = $query->select([
            "{$planTable}.id_plan",
            "{$planTable}.Nombre",
            "{$planTable}.Ubicacion",
            "{$planTable}.motivo",
            "{$planTable}.descripcion",
            "{$planTable}.id_unidad",
            "{$planTable}.id_usuario",
            "{$planTable}.id_catalogo",
            "{$planTable}.id_estado",
            "{$planTable}.fecha_presentacion",
            "{$planTable}.ultima_modificacion",
        ]);

        return DataTables::of($data)
            ->addIndexColumn()

            /* ------------------------------------------
               FECHA PRESENTACIÓN
               ---------------------------------------- */
            ->addColumn('fecha_presentacion', function ($p) {
                return $p->fecha_presentacion
                    ? \Carbon\Carbon::parse($p->fecha_presentacion)->format('d/m/Y')
                    : 'No tiene';
            })

            /* ------------------------------------------
               ÚLTIMA MODIFICACIÓN
               ---------------------------------------- */
            ->addColumn('ultima_modificacion', function ($p) {
                return $p->ultima_modificacion
                    ? \Carbon\Carbon::parse($p->ultima_modificacion)->format('d/m/Y')
                    : 'No tiene';
            })

            /* ------------------------------------------
               UNIDAD (relación)
               ---------------------------------------- */
            ->addColumn('unidad', fn($p) => optional($p->unidadOrganizativa)->Nombre ?? 'No tiene')
            ->filterColumn('unidad', function ($q, $keyword) {
                $q->whereHas('unidadOrganizativa', fn($qq) => $qq->where('Nombre', 'like', "%{$keyword}%"));
            })
            ->orderColumn('unidad', function ($q, $order) use ($unidadTable, $planTable) {
                $q->orderBy(
                    UnidadOrganizativa::select('Nombre')
                        ->whereColumn("{$unidadTable}.id_unidad", "{$planTable}.id_unidad"),
                    $order
                );
            })

            /* ------------------------------------------
               USUARIO CREADOR
               ---------------------------------------- */
            ->addColumn('usuario_creador', fn($p) => optional($p->usuario)->Usuario ?? 'No tiene')
            ->filterColumn('usuario_creador', function ($q, $keyword) {
                $q->whereHas('usuario', fn($qq) => $qq->where('Usuario', 'like', "%{$keyword}%"));
            })
            ->orderColumn('usuario_creador', function ($q, $order) use ($userTable, $planTable) {
                $q->orderBy(
                    Usuario::select('Usuario')
                        ->whereColumn("{$userTable}.id_usuario", "{$planTable}.id_usuario"),
                    $order
                );
            })

            /* ------------------------------------------
               CATÁLOGO
               ---------------------------------------- */
            ->addColumn('catalogo', fn($p) => optional($p->catalogo)->Nombre ?? 'No tiene')
            ->filterColumn('catalogo', function ($q, $keyword) {
                $q->whereHas('catalogo', fn($qq) => $qq->where('Nombre', 'like', "%{$keyword}%"));
            })
            ->orderColumn('catalogo', function ($q, $order) use ($cataTable, $planTable) {
                $q->orderBy(
                    Catalogo::select('Nombre')
                        ->whereColumn("{$cataTable}.id_catalogo", "{$planTable}.id_catalogo"),
                    $order
                );
            })

            /* ------------------------------------------
               ESTADO
               ---------------------------------------- */
            ->addColumn('estado', fn($p) => optional($p->estadoPlan)->nombre_estado ?? 'No tiene')
            ->filterColumn('estado', function ($q, $keyword) {
                $q->whereHas('estadoPlan', fn($qq) => $qq->where('nombre_estado', 'like', "%{$keyword}%"));
            })
            ->orderColumn('estado', function ($q, $order) use ($estadoTable, $planTable) {
                $q->orderBy(
                    EstadoPlan::select('nombre_estado')
                        ->whereColumn("{$estadoTable}.id_estado", "{$planTable}.id_estado"),
                    $order
                );
            })

            /* ------------------------------------------
               BOTONES DE ACCIÓN
               ---------------------------------------- */
            ->addColumn('action', function ($p) use ($user) {
                $html = '<div class="d-flex justify-content-center gap-1">';

                // Mandar Plan (solo Responsable -> id_rol=2)
                if ($user->roles->contains('id_rol', 2)) {
                    $html .= '<button type="button" class="btn btn-success btn-xs btn-mandar-plan" '
                        . 'data-id="' . $p->id_plan . '" title="Mandar Plan">'
                        . '<i class="fa fa-paper-plane"></i> Mandar'
                        . '</button>';
                }

                // Reporte PDF (roles 2 ó 3) si hay archivo
                if (($user->roles->contains('id_rol', 2) || $user->roles->contains('id_rol', 3)) && !empty($p->Ubicacion)) {
                    $url = asset("storage/{$p->Ubicacion}");
                    $html .= '<a class="btn btn-secondary btn-xs" href="' . $url . '" target="_blank" style="color:white;">'
                        . '<i class="fa fa-file-pdf"></i> Reporte'
                        . '</a>';
                }

                // Corregir (roles 2 ó 3) si estado < 9
                if (($user->roles->contains('id_rol', 2) || $user->roles->contains('id_rol', 3)) && $p->id_estado < 9) {
                    $html .= '<a href="/#/Plan/detallado?id=' . $p->id_plan . '" '
                        . 'class="btn btn-info btn-xs btn-corregir-mejor-plan" style="color:white;">'
                        . '<i class="fa fa-edit"></i> Corregir'
                        . '</a>';
                }

                // Detalles (todos)
                // $html .= '<button class="btn btn-info btn-xs btn-ver-evaluacion" data-id="' . $p->id_plan . '">'
                // . '<i class="fa fa-eye"></i> Detalles'
                // . '</button>';

                $html .= '</div>';
                return $html;
            })

            ->rawColumns(['action'])
            ->make(true);
    }


    public function aprobar(Request $request)
    {
        $request->validate([
            'id_plan' => 'required|integer',
            'id_estado' => 'required|integer',
        ]);

        $plan = Plan::findOrFail($request->id_plan);
        $plan->id_estado = $request->id_estado;
        $plan->save();

        return response()->json(['msg' => 'Plan aprobado correctamente.']);
    }
    public function corregir(Request $request)
    {
        // =======================================================
        // VALIDACIÓN DE PARÁMETROS
        // =======================================================
        $request->validate([
            'id_plan'       => 'required|integer',             // ID del plan combinado (final)
            'id_estado'     => 'required|integer',             // Estado a aplicar a los planes origen (cuando corresponda)
            'fecha_entrega' => 'nullable|date_format:Y-m-d',   // Fecha seleccionada en modal (opcional)
        ]);

        $idPlanFinal   = (int) $request->id_plan;
        $estadoDestino = (int) $request->id_estado;
        $fechaEntrega  = $request->input('fecha_entrega'); // string YYYY-MM-DD o null

        // =======================================================
        // 1. RELACIONES ORIGEN
        // =======================================================
        $relaciones = \App\Models\PlanCompletado::where('id_plan_final', $idPlanFinal)->get();
        if ($relaciones->isEmpty()) {
            return response()->json(['msg' => 'No se encontraron planes relacionados.'], 404);
        }

        // =======================================================
        // 2. PLAN FINAL + ÚLTIMO DETALLE (NO MODIFICAR FECHAS AQUÍ)
        // =======================================================
        $detalleFinal = \App\Models\DetallePlan::where('id_plan', $idPlanFinal)
            ->orderByDesc('version')
            ->first();
        if (!$detalleFinal) {
            return response()->json(['msg' => 'No se encontró detalle del plan final.'], 404);
        }

        // -------------------------------------------------------
        // Normalizar fases del plan final (para extraer obs)
        // -------------------------------------------------------
        $fasesFinal = [];
        for ($i = 1; $i <= 10; $i++) {
            $campo     = "fase_$i";
            $contenido = $detalleFinal->$campo;
            if (is_null($contenido)) {
                $fasesFinal[$i] = ['fase' => $i, 'titulo' => "Fase $i", 'datos' => []];
                continue;
            }
            // Convertir a array (json_encode/json_decode asegura deep)
            $fasesFinal[$i] = json_decode(json_encode($contenido), true);
            if (!isset($fasesFinal[$i]['datos']) || !is_array($fasesFinal[$i]['datos'])) {
                $fasesFinal[$i]['datos'] = [];
            }
        }

        // =======================================================
        // 3. MAPA UnidadAsociada -> id_plan_origen
        // =======================================================
        $planesOrigen = \App\Models\Plan::with('catalogo')
            ->whereIn('id_plan', $relaciones->pluck('id_plan_origen'))
            ->get();

        $unidadToPlan = [];
        foreach ($planesOrigen as $po) {
            $nombre = $po->catalogo->Nombre ?? null;
            if ($nombre) {
                $unidadToPlan[$nombre] = $po->id_plan;
            }
        }

        // =======================================================
        // 4. EXTRAER OBSERVACIONES NUEVAS DESDE PLAN FINAL
        //     Estructura resultante: $obsNuevas[plan_id_origen][numFase][] = observacion
        // =======================================================
        $obsNuevas = [];
        foreach ($fasesFinal as $numFase => $faseFinal) {
            foreach ($faseFinal['datos'] as $datoFinal) {
                if (empty($datoFinal['observacion'])) {
                    continue;
                }
                $unidadAsociada = $datoFinal['unidadAsociada'] ?? null;
                if (!$unidadAsociada) {
                    continue;
                }
                $planOrigenId = $unidadToPlan[$unidadAsociada] ?? null;
                if (!$planOrigenId) {
                    continue;
                }
                $obsNuevas[$planOrigenId][$numFase][] = $datoFinal['observacion'];
            }
        }

        // =======================================================
        // 5. IDENTIFICAR QUÉ PLANES ORIGEN RECIBIERON OBSERVACIONES
        //    (no contemos valores vacíos / null / cadena vacía / '[]')
        // =======================================================
        $planesConObs = [];
        foreach ($obsNuevas as $pid => $porFase) {
            foreach ($porFase as $listaObs) {
                $hay = false;
                foreach ($listaObs as $o) {
                    if ($o !== null && $o !== '' && $o !== '[]') {
                        $hay = true;
                        break;
                    }
                }
                if ($hay) {
                    $planesConObs[$pid] = true;
                    break;
                }
            }
        }

        // =======================================================
        // 6. APLICAR SOLO A LOS PLANES QUE TIENEN OBSERVACIONES
        // =======================================================
        $planesActualizados = [];

        foreach ($planesOrigen as $planPadre) {
            $planPadreId = $planPadre->id_plan;

            // 🔒 Saltar planes sin observaciones nuevas
            if (empty($planesConObs[$planPadreId])) {
                continue;
            }

            // ---------------------------------------------------
            // Cambiar estado destino
            // ---------------------------------------------------
            $planPadre->id_estado = $estadoDestino;

            // ---------------------------------------------------
            // Fecha de entrega opcional -> fecha_presentacion
            // Limpiar ultima_modificacion (solo en ORIGEN afectado)
            // ---------------------------------------------------
            if ($fechaEntrega) {
                $planPadre->fecha_presentacion  = $fechaEntrega;
                $planPadre->ultima_modificacion = null;
            }

            $planPadre->save();
            $planesActualizados[] = $planPadreId;

            // -------------------------------------------
            // Cargar TODAS las versiones Detalle del plan
            // -------------------------------------------
            $detallesOrigen = \App\Models\DetallePlan::where('id_plan', $planPadreId)->get();

            // Observaciones agrupadas para este plan
            $obsPlan = $obsNuevas[$planPadreId] ?? [];

            foreach ($detallesOrigen as $detalle) {
                $modificado = false;

                for ($i = 1; $i <= 10; $i++) {
                    $campoFase = "fase_$i";
                    $contenido = $detalle->$campoFase;

                    if (is_null($contenido)) {
                        continue;
                    }

                    $faseArr = json_decode(json_encode($contenido), true);

                    // Limpiar observaciones generales previas
                    if (isset($faseArr['observaciones_generales'])) {
                        unset($faseArr['observaciones_generales']);
                        $modificado = true;
                    }

                    // Limpiar observaciones por registro
                    if (isset($faseArr['datos']) && is_array($faseArr['datos'])) {
                        foreach ($faseArr['datos'] as &$item) {
                            if (isset($item['observacion'])) {
                                unset($item['observacion']);
                                $modificado = true;
                            }
                        }
                        unset($item);
                    } else {
                        $faseArr['datos'] = [];
                    }

                    // Insertar NUEVAS obs (alineadas por índice en la fase final)
                    if (!empty($obsPlan[$i])) {
                        $listaObs   = $obsPlan[$i];
                        $countDatos = count($faseArr['datos']);
                        $max        = min($countDatos, count($listaObs));
                        for ($k = 0; $k < $max; $k++) {
                            $obs = $listaObs[$k];
                            if ($obs !== null && $obs !== '' && $obs !== '[]') {
                                $faseArr['datos'][$k]['observacion'] = $obs;
                                $modificado = true;
                            }
                        }
                    }

                    // Reasignar
                    $detalle->$campoFase = $faseArr;
                }

                if ($modificado) {
                    $detalle->save();
                }
            }
        }

        // =======================================================
        // RESPUESTA
        // =======================================================
        return response()->json([
            'msg'                => 'Se actualizaron los planes originales con observaciones.',
            'fecha_entrega'      => $fechaEntrega,   // eco
            'estado_aplicado'    => $estadoDestino,
            'planes_actualizados' => $planesActualizados,
            'total_actualizados' => count($planesActualizados),
        ]);
    }






    public function mandarObservaciones(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:plan,id_plan',
        ]);

        foreach ($request->ids as $idPlan) {
            $planOriginal = Plan::with('detallePlan')->findOrFail($idPlan);

            // Crear nuevo plan como copia
            $nuevoPlan = $planOriginal->replicate();
            $nuevoPlan->id_estado = 1; // Estado Borrador
            $nuevoPlan->save();

            // Replicar fases eliminando 'observacion'
            foreach ($planOriginal->detallePlan as $detalle) {
                $faseData = json_decode($detalle->json, true);

                if (is_array($faseData)) {
                    foreach ($faseData as &$fase) {
                        if (isset($fase['datos'])) {
                            foreach ($fase['datos'] as &$dato) {
                                unset($dato['observacion']);
                            }
                        }
                    }
                }

                $nuevoPlan->detallePlan()->create([
                    'fase' => $detalle->fase,
                    'json' => json_encode($faseData),
                ]);
            }
        }

        return response()->json(['msg' => 'Planes clonados y observaciones eliminadas.']);
    }


    public function listarPlanesAprobados()
    {
        $user = Auth::user();

        // Buscar planes con estado = 5 (Aprobado), de la misma unidad que el usuario y tipo Pislea (id_tipo_plan = 3)
        $planes = Plan::with(['tipoPlan', 'unidadOrganizativa', 'catalogo', 'usuario'])
            ->where('id_estado', 5) // Estado "Aprobado"
            ->where('id_unidad', $user->id_unidad) // Unidad del usuario responsable
            ->where('id_tipo', 3) // Tipo Pislea
            ->get();

        return response()->json([
            'data' => $planes
        ]);
    }
    public function listarPlanesObservables()
    {
        // ================================
        // PLANES EN ESTADO 6, 7 u 8
        // ================================
        $planes = Plan::with(['tipoPlan', 'catalogo', 'estadoPlan', 'unidadOrganizativa'])

            ->whereIn('id_estado', [6, 7, 8])
            ->get();


        // ================================
        // OBTENER PLANES COMBINADOS Y PADRES
        // ================================
        $completados = PlanCompletado::with(['planOrigen.estadoPlan', 'planOrigen.catalogo'])


            ->whereIn('id_plan_final', $planes->pluck('id_plan'))
            ->get()
            ->groupBy('id_plan_final');

        // Asociar padres a cada plan
        foreach ($planes as $plan) {
            $padres = $completados[$plan->id_plan] ?? [];
            $plan->padres = collect($padres)->pluck('planOrigen');
        }

        return response()->json([
            'success' => true,
            'planes' => $planes,
            'msg' => 'Planes observables cargados correctamente.',
        ]);
    }





    public function show(Request $r)
    {
        $plan = Plan::with(['tipoPlan', 'unidadOrganizativa', 'usuario', 'catalogo'])
            ->findOrFail($r->id);

        return response()->json([
            'success' => true,
            'data' => $plan,
            'msg' => trans('messages.listed'),
        ]);
    }

    public function list()
    {
        $tipos = TipoPlan::select('id_tipo', 'Nombre')->whereNull('deleted_at')->get();
        $unidades = UnidadOrganizativa::select('id_unidad', 'Nombre')->whereNull('deleted_at')->get();
        $usuarios = Usuario::select('id_usuario', 'Usuario')->whereNull('deleted_at')->get();

        return response()->json([
            'success' => true,
            'tipos' => $tipos,
            'unidades' => $unidades,
            'usuarios' => $usuarios,
            'msg' => trans('messages.listed')
        ]);
    }
    public function store(Request $r)
    {
        $me = Auth::user();
        $p = $r->id_plan ? Plan::findOrFail($r->id_plan) : new Plan();
        $isNew = !$r->id_plan;

        if ($isNew) {
            $p->CreatorIP = $r->ip();
            $p->CreatorUserName = $me->Usuario;
            $p->CreatorFullUserName = $me->Nombre;
        }

        // ===========================================
        // CAMPOS PRINCIPALES
        // ===========================================
        $p->Nombre = $r->Nombre;
        $p->Ubicacion = $r->Ubicacion ?? null;

        $p->id_estado = $isNew
            ? EstadoPlan::where('nombre_estado', 'Borrador')->value('id_estado')
            : $r->id_estado;

        // ===========================================
        // FORZAR ID_TIPO = 3
        // ===========================================
        $p->id_tipo = 3;

        $p->id_unidad = $me->id_unidad;
        $p->id_catalogo = $me->id_catalogo;
        $p->id_usuario = $me->id_usuario;

        // ===========================================
        // NUEVOS CAMPOS: MOTIVO Y DESCRIPCIÓN
        // ===========================================
        $p->motivo = $r->motivo;
        $p->descripcion = $r->descripcion;

        $p->UpdaterIP = $r->ip();
        $p->UpdaterUserName = $me->Usuario;
        $p->UpdaterFullUserName = $me->Nombre;

        $p->save();

        return response()->json([
            'success' => true,
            'data' => $p,
            'msg' => $r->id_plan ? trans('messages.updated') : trans('messages.added')
        ]);
    }
    public function listarResumenPlanesAdmin()
    {
        $user = Auth::user();

        $query = Plan::with('estadoPlan')
            ->where('id_tipo', 3) // 👉 SOLO PISLEA
            ->whereNull('deleted_at');

        // =============================
        // FILTRADO SEGÚN ROL
        // =============================
        if ($user->roles->contains('id_rol', 1)) {
            // Administrador: sus planes en estado 1 al 5
            $query->where('id_usuario', $user->id_usuario)
                ->whereIn('id_estado', [1, 2, 3, 4, 5]);
        } elseif ($user->roles->contains('id_rol', 2)) {
            // Responsable: sus planes en estado 6 al 9
            $query->where('id_usuario', $user->id_usuario)
                ->whereIn('id_estado', [6, 7, 8, 9]);
        } elseif ($user->roles->contains('id_rol', 3)) {
            // Verificador: todos los planes en estado 6 al 9
            $query->whereIn('id_estado', [6, 7, 8, 9]);
        } else {
            // Otros roles (por seguridad): no ver nada
            $query->whereRaw('1 = 0');
        }

        // ============================
        // PLANES
        // ============================
        $planes = $query->get()->map(function ($p) {
            return [
                'id_plan' => $p->id_plan,
                'Nombre' => $p->Nombre,
                'id_estado' => $p->id_estado,
                'nombre_estado' => optional($p->estadoPlan)->nombre_estado,
            ];
        });

        // ============================
        // ESTADÍSTICAS
        // ============================
        $estadisticasQuery = Plan::where('id_tipo', 3)
            ->whereNull('deleted_at');

        if ($user->roles->contains('id_rol', 1)) {
            $estadisticasQuery->where('id_usuario', $user->id_usuario)
                ->whereIn('id_estado', [1, 2, 3, 4, 5]);
        } elseif ($user->roles->contains('id_rol', 2)) {
            $estadisticasQuery->where('id_usuario', $user->id_usuario)
                ->whereIn('id_estado', [6, 7, 8, 9]);
        } elseif ($user->roles->contains('id_rol', 3)) {
            $estadisticasQuery->whereIn('id_estado', [6, 7, 8, 9]);
        } else {
            $estadisticasQuery->whereRaw('1 = 0');
        }

        $estados = $estadisticasQuery
            ->selectRaw('id_estado, COUNT(*) as cantidad')
            ->groupBy('id_estado')
            ->get()
            ->map(function ($e) {
                return [
                    'nombre' => EstadoPlan::find($e->id_estado)->nombre_estado ?? 'Desconocido',
                    'cantidad' => $e->cantidad,
                ];
            });

        return response()->json([
            'planes' => $planes,
            'estados' => $estados,
        ]);
    }

    public function destroy(Request $r)
    {
        $p = Plan::findOrFail($r->id);

        $p->deleted_at = Carbon::now();
        $p->DeleterUserName = Auth::user()->Usuario;
        $p->DeleterFullUserName = Auth::user()->Nombre;
        $p->DeleterIP = $r->ip();
        $p->Nombre .= '#' . Str::random(5);
        $p->save();

        return response()->json([
            'success' => true,
            'msg' => trans('messages.deleted')
        ]);
    }
}
