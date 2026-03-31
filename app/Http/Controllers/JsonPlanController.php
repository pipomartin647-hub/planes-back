<?php

namespace App\Http\Controllers;

use App\Models\DetallePlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Plan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use setasign\Fpdi\Fpdi;
use App\Models\PlanCompletado;

class JsonPlanController extends Controller
{
    public function guardar(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'fases' => 'required|array',
        ]);

        $idPlan = $request->input('id');
        $fases = $request->input('fases');
        $usuario = Auth::user();

        $ultimaVersion = DetallePlan::where('id_plan', $idPlan)->max('version') ?? 0;
        $nuevaVersion = $ultimaVersion + 1;

        try {
            DB::beginTransaction();

            $plan = Plan::findOrFail($idPlan);

            $detalle = new DetallePlan();
            $detalle->id_plan = $idPlan;
            $detalle->id_tipo = 2;
            $detalle->version = $nuevaVersion;
            // ===========================================
            // CAMBIO DE ESTADO SEGÚN ROL Y ESTADO ACTUAL
            // ===========================================
            $estadoActual = $plan->id_estado;
            $esAdministrador = $usuario->roles->contains('id_rol', 1);
            $esResponsable   = $usuario->roles->contains('id_rol', 2);
            $esVerificador   = $usuario->roles->contains('id_rol', 3);
            // ESTADOS FINALES QUE SE MANTIENEN
            if ($estadoActual == 5) {
                $detalle->id_estado = $estadoActual;
            }

            // ADMINISTRADOR
            elseif ($esAdministrador) {
                if ($estadoActual == 1) {
                    // Borrador → Completado
                    $detalle->id_estado = 2;
                    $plan->id_estado = 2;
                } elseif ($estadoActual == 3) {
                    // Corrección → Completado + Corrección
                    $detalle->id_estado = 4;
                    $plan->id_estado = 4;
                } else {
                    // Otros → mantener
                    $detalle->id_estado = $estadoActual;
                }
            }
            // RESPONSABLE
            elseif ($esResponsable) {
                if ($estadoActual == 2) {
                    // Completado → Corrección
                    $detalle->id_estado = 3;
                    $plan->id_estado = 3;
                } elseif ($estadoActual == 4) {
                    // Completado + Corrección → Corrección (vuelta del ciclo)
                    $detalle->id_estado = 3;
                    $plan->id_estado = 3;
                } else {
                    $detalle->id_estado = $estadoActual;
                }
            }
            // VERIFICADOR
            elseif ($esVerificador) {
                if (in_array($estadoActual, [6, 8])) {
                    // Aprobado u Observado → Verificado
                    $detalle->id_estado = 7;
                    $plan->id_estado = 7;
                } else {
                    // Otros → mantener
                    $detalle->id_estado = $estadoActual;
                }
            }


            // Otros roles
            else {
                $detalle->id_estado = $estadoActual;
            }



            // ========================================================
            // GUARDAR TODAS LAS FASES
            // ========================================================
            for ($i = 1; $i <= 10; $i++) {
                $fase = collect($fases)->firstWhere('fase', $i);
                $detalle->{"fase_$i"} = $fase ?? null;
            }

            $detalle->CreatorUserName = $usuario->Usuario;
            $detalle->CreatorFullUserName = $usuario->Nombre;
            $detalle->CreatorIP = $request->ip();
            $detalle->save();

            // ========================================================
            // GENERAR PDF (portada + horizontal)
            // ========================================================
            $unidad = $usuario->unidadOrganizativa->Nombre ?? 'Unidad no definida';
            $unidadAsociada = $usuario->catalogo->Nombre ?? 'Unidad no definida';
            $responsable = $usuario->Nombre ?? 'Responsable no definido';
            $anio = now()->year;

            $tempPath = storage_path('app/temp/');
            File::ensureDirectoryExists($tempPath);

            $pdfVertical = PDF::loadView('pdf.plan_portada', [
                'fases' => $fases,
                'unidad' => $unidad,
                'unidadAsociada' => $unidadAsociada,
                'responsable' => $responsable,
                'anio' => $anio,
                'version' => $nuevaVersion,
            ])->setPaper('A4', 'portrait');
            $pdfVertical->save("{$tempPath}vertical.pdf");

            $pdfHorizontal = PDF::loadView('pdf.plan_horizontal', [
                'fases' => $fases,
                'unidad' => $unidad,
                'unidadAsociada' => $unidadAsociada,
                'responsable' => $responsable,
                'anio' => $anio,
                'version' => $nuevaVersion,
            ])->setPaper('A4', 'landscape');
            $pdfHorizontal->save("{$tempPath}horizontal.pdf");

            // Fusionar ambos
            $pdf = new Fpdi();
            foreach (['vertical.pdf', 'horizontal.pdf'] as $file) {
                $full = $tempPath . $file;
                $pageCount = $pdf->setSourceFile($full);
                for ($i = 1; $i <= $pageCount; $i++) {
                    $tpl = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tpl);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tpl);
                }
            }

            $fileName = "plan_{$idPlan}_v{$nuevaVersion}.pdf";
            $rutaStorage = "reportes_planes/{$fileName}";
            Storage::disk('public')->put($rutaStorage, $pdf->Output('S'));

            $plan->Ubicacion = $rutaStorage;
            // ========================================================
            // FECHAS: lógica según etapa del plan
            // ========================================================
            $fechaPresentacion = $request->input('fecha_presentacion');

            if ($plan->id_estado >= 6) {
                // ----- Etapa de verificación en adelante -----

                // VERIFICADOR: puede establecer la fecha de presentación (si se envía)
                if ($esVerificador && $fechaPresentacion) {
                    $plan->fecha_presentacion  = $fechaPresentacion;
                    $plan->ultima_modificacion = null; // reinicia
                }

                // RESPONSABLE: registra última modificación si ya hay fecha_presentacion
                if ($esResponsable && !empty($plan->fecha_presentacion)) {
                    $plan->ultima_modificacion = now()->format('Y-m-d');
                }
            } else {
                // ----- Etapa previa (borrador / completado / corrección) -----

                // RESPONSABLE: establece fecha de presentación
                if ($esResponsable && $fechaPresentacion) {
                    $plan->fecha_presentacion  = $fechaPresentacion;
                    $plan->ultima_modificacion = null;
                }

                // ADMINISTRADOR: marca última modificación si ya existe fecha de presentación
                if ($esAdministrador && !empty($plan->fecha_presentacion)) {
                    $plan->ultima_modificacion = now()->format('Y-m-d');
                }
            }


            $plan->save();


            DB::commit();
            return response()->json(['message' => 'Versión y PDF guardados correctamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al guardar plan',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    public function guardarTemporal(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'fases' => 'required|array',
        ]);

        $idPlan = $request->input('id');
        $fases = $request->input('fases');
        $usuario = Auth::user();

        try {
            DB::beginTransaction();

            // Obtener el plan
            $plan = Plan::findOrFail($idPlan);

            // Determinar la versión a usar
            if ($plan->id_estado == 1) {
                // Si es borrador → siempre usar versión 0
                $version = 0;
            } else {
                // Si no es borrador → usar la última versión existente
                $version = DetallePlan::where('id_plan', $idPlan)->max('version') ?? 1;
            }

            // Crear o actualizar el detalle con la versión correspondiente
            $detalle = DetallePlan::updateOrCreate(
                ['id_plan' => $idPlan, 'version' => $version],
                [
                    'id_tipo' => $plan->id_tipo,
                    'id_estado' => $plan->id_estado,
                    'CreatorUserName' => $usuario->Usuario,
                    'CreatorFullUserName' => $usuario->Nombre,
                    'CreatorIP' => $request->ip(),
                ]
            );

            // Guardar las fases 1 → 10
            for ($i = 1; $i <= 10; $i++) {
                $fase = collect($fases)->firstWhere('fase', $i);
                $detalle->{"fase_$i"} = $fase ?? null;
            }

            $detalle->save();

            DB::commit();
            return response()->json(['message' => 'Guardado temporal realizado.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al guardar temporal',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }




    public function cargar(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $idPlan = $request->input('id');

        $detalle = DetallePlan::where('id_plan', $idPlan)
            ->orderByDesc('version')
            ->first();

        if (!$detalle) {
            $titulos = [
                "Datos del responsable",
                "Equipo de implementación",
                "Conocimiento en software",
                "Capacitación y sensibilización",
                "Inventario de software de escritorio",
                "Inventario de servidores",
                "Inventario sistemas aplicaciones y servicios",
                "Inventario de software",
                "Conjunto de datos",
                "Normativa de aplicación a software abierto"
            ];

            $fases = [];
            foreach ($titulos as $i => $titulo) {
                $fases[] = [
                    'fase' => $i + 1,
                    'titulo' => $titulo,
                    'datos' => []
                ];
            }

            return response()->json([
                'id' => $idPlan,
                'version' => 0,
                'fases' => $fases
            ], 200);
        }

        $fases = [];
        for ($i = 1; $i <= 10; $i++) {
            $fases[] = $detalle->{"fase_$i"} ?? [
                'fase' => $i,
                'titulo' => "Fase $i",
                'datos' => []
            ];
        }

        return response()->json([
            'id' => $idPlan,
            'version' => $detalle->version,
            'fases' => $fases
        ], 200);
    }
    public function finalizarCombinado(Request $request)
    {
        $request->validate([
            'planes' => 'required|array|min:1',
            'nombre' => 'required|string|max:255',
            'motivo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $usuario = Auth::user();
        $planesSeleccionados = $request->input('planes');
        $nombre = $request->input('nombre');
        $motivo = $request->input('motivo');
        $descripcion = $request->input('descripcion');

        $fasesCombinadas = [];
        $primerPlan = null;
        $contadorId = 1; // 🔢 Contador único para los ID internos de los datos

        foreach ($planesSeleccionados as $plan) {
            $id_plan = is_array($plan) ? $plan['id_plan'] : $plan;

            $detalle = DetallePlan::where('id_plan', $id_plan)->latest('version')->first();
            if (!$detalle) continue;

            $planActual = Plan::with(['catalogo', 'unidadOrganizativa', 'usuario'])->find($id_plan);
            if (!$primerPlan) $primerPlan = $planActual;

            $unidadAsociadaActual = $planActual->catalogo->Nombre ?? 'Catálogo no definido';

            for ($i = 1; $i <= 10; $i++) {
                $fase = $detalle->{"fase_$i"};
                if (!$fase || !is_array($fase)) continue;

                $datosFase = $fase['datos'] ?? [];
                $tituloFase = $fase['titulo'] ?? "Fase $i";

                foreach ($datosFase as &$dato) {
                    unset($dato['observacion']); // ❌ eliminar observación
                    if (!isset($dato['unidadAsociada'])) {
                        $dato['unidadAsociada'] = $unidadAsociadaActual;
                    }

                    // ✅ Asignar nuevo ID incremental único
                    $dato['id'] = $contadorId++;
                }
                unset($dato);

                if (!isset($fasesCombinadas[$i])) {
                    $fasesCombinadas[$i] = [
                        'fase' => $i,
                        'titulo' => $tituloFase,
                        'datos' => [],
                    ];
                }

                $fasesCombinadas[$i]['datos'] = array_merge(
                    $fasesCombinadas[$i]['datos'],
                    $datosFase
                );
            }
        }

        $fases = array_values($fasesCombinadas);

        DB::beginTransaction();
        try {
            // ==========================
            // CREAR NUEVO PLAN
            // ==========================
            $planNuevo = new Plan();
            $planNuevo->Nombre = $nombre;
            $planNuevo->motivo = $motivo;
            $planNuevo->descripcion = $descripcion;
            $planNuevo->id_estado = 6;

            $planNuevo->id_tipo = 3;

            $planNuevo->id_unidad = $usuario->id_unidad;
            $planNuevo->id_catalogo = 1;
            $planNuevo->id_usuario = $usuario->id_usuario;
            $planNuevo->CreatorIP = $request->ip();
            $planNuevo->CreatorUserName = $usuario->Usuario;
            $planNuevo->CreatorFullUserName = $usuario->Nombre;
            $planNuevo->save();

            // ==========================
            // GUARDAR DETALLE DE PLAN
            // ==========================
            $detalle = new DetallePlan();
            $detalle->id_plan = $planNuevo->id_plan;
            $detalle->id_tipo = 2;
            $detalle->version = 1;
            $detalle->id_estado = 6;

            for ($i = 1; $i <= 10; $i++) {
                $campo = "fase_$i";
                $detalle->$campo = $fasesCombinadas[$i] ?? ['fase' => $i, 'titulo' => "Fase $i", 'datos' => []];
            }

            $detalle->CreatorUserName = $usuario->Usuario;
            $detalle->CreatorFullUserName = $usuario->Nombre;
            $detalle->CreatorIP = $request->ip();
            $detalle->save();

            // ==========================
            // REGISTRO EN plan_completado
            // ==========================
            foreach ($planesSeleccionados as $plan) {
                $id_plan = is_array($plan) ? $plan['id_plan'] : $plan;

                PlanCompletado::create([
                    'id_plan_origen' => $id_plan,
                    'id_plan_final' => $planNuevo->id_plan,
                    'CreatorUserName' => $usuario->Usuario,
                    'CreatorFullUserName' => $usuario->Nombre,
                    'CreatorIP' => $request->ip(),
                ]);
            }

            // ==========================
            // GENERAR PDF FINAL
            // ==========================
            $unidad = $primerPlan->unidadOrganizativa->Nombre ?? 'Unidad no definida';
            $unidadAsociada = $primerPlan->catalogo->Nombre ?? 'Catálogo no definido';
            $responsable = $primerPlan->usuario->Nombre ?? 'Responsable no definido';
            $responsableActual = $usuario->Nombre ?? 'Responsable no definido';
            $anio = now()->year;
            $version = 1;

            $tempPath = storage_path('app/temp/');
            File::ensureDirectoryExists($tempPath);

            $pdfVertical = PDF::loadView('pdf.plan_portada', compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'responsableActual', 'anio', 'version'))
                ->setPaper('A4', 'portrait');
            $pdfVertical->save("{$tempPath}vertical.pdf");

            $pdfHorizontal = PDF::loadView('pdf.plan_horizontal', compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'anio', 'version'))
                ->setPaper('A4', 'landscape');
            $pdfHorizontal->save("{$tempPath}horizontal.pdf");

            $pdf = new \setasign\Fpdi\Fpdi();
            foreach (['vertical.pdf', 'horizontal.pdf'] as $file) {
                $full = $tempPath . $file;
                $pageCount = $pdf->setSourceFile($full);
                for ($i = 1; $i <= $pageCount; $i++) {
                    $tpl = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tpl);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tpl);
                }
            }

            $fileName = "plan_{$planNuevo->id_plan}_v1.pdf";
            $rutaStorage = "reportes_planes/{$fileName}";
            Storage::disk('public')->put($rutaStorage, $pdf->Output('S'));

            $planNuevo->Ubicacion = $rutaStorage;
            $planNuevo->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'plan' => $planNuevo,
                'pdf_url' => asset("storage/{$rutaStorage}")
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al guardar plan combinado',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    public function registrarObservaciones(Request $request)
    {
        $request->validate([
            'id_plan_combinado' => 'required|integer|exists:plan,id_plan',
        ]);

        DB::beginTransaction();
        try {
            $usuario = Auth::user();
            $idPlan  = (int) $request->input('id_plan_combinado');

            // ----------------------------------------------------
            // PLAN FINAL + ÚLTIMA VERSIÓN ANTERIOR (para copiar obs)
            // ----------------------------------------------------
            $plan = Plan::with(['unidadOrganizativa', 'catalogo', 'usuario'])->lockForUpdate()->findOrFail($idPlan);
            $detalleAnterior = DetallePlan::where('id_plan', $idPlan)->latest('version')->first();
            $version = $detalleAnterior ? $detalleAnterior->version + 1 : 1;

            // ----------------------------------------------------
            // PLANES ORIGEN (relación PlanCompletado)
            // ----------------------------------------------------
            $relaciones      = PlanCompletado::where('id_plan_final', $idPlan)->get();
            $planesOrigenIds = $relaciones->pluck('id_plan_origen')->toArray();

            $fasesCombinadas = [];
            $primerPlan      = null; // (por si lo necesitas luego)

            foreach ($planesOrigenIds as $idOrigen) {
                $detalle = DetallePlan::where('id_plan', $idOrigen)->latest('version')->first();
                if (!$detalle) {
                    continue;
                }

                $planActual = Plan::with(['catalogo'])->find($idOrigen);
                if (!$primerPlan) {
                    $primerPlan = $planActual;
                }

                $unidadAsociadaActual = $planActual->catalogo->Nombre ?? 'Catálogo no definido';

                // ------------------------------------------------
                // Recorrer fases 1-10 del detalle del plan origen
                // ------------------------------------------------
                for ($i = 1; $i <= 10; $i++) {
                    $fase = $detalle->{"fase_$i"};
                    if (!$fase || !is_array($fase)) {
                        continue;
                    }

                    $datosFase   = $fase['datos']  ?? [];
                    $tituloFase  = $fase['titulo'] ?? "Fase $i";

                    // Inicializar estructura en combinado si no existe
                    if (!isset($fasesCombinadas[$i])) {
                        $fasesCombinadas[$i] = [
                            'fase'    => $i,
                            'titulo'  => $tituloFase,
                            'datos'   => [],
                            'id_counter' => 1,
                            // 'observaciones_generales' se inyectará más adelante (desde detalleAnterior del plan final)
                        ];
                    }

                    // Reasignar IDs y limpiar campo 'observacion' por registro
                    foreach ($datosFase as &$dato) {
                        unset($dato['observacion']); // seguimos descartando obs por registro (avísame si quieres preservarlas)

                        if (!isset($dato['unidadAsociada'])) {
                            $dato['unidadAsociada'] = $unidadAsociadaActual;
                        }

                        // ID único incremental dentro de la fase combinada
                        $dato['id'] = $fasesCombinadas[$i]['id_counter']++;
                    }
                    unset($dato);

                    // Fusionar datos
                    $fasesCombinadas[$i]['datos'] = array_merge(
                        $fasesCombinadas[$i]['datos'],
                        $datosFase
                    );
                }
            }

            // ----------------------------------------------------
            // INYECTAR OBSERVACIONES GENERALES DESDE DETALLE ANTERIOR
            // ----------------------------------------------------
            if ($detalleAnterior) {
                for ($i = 1; $i <= 10; $i++) {
                    $faseAnt = $detalleAnterior->{"fase_$i"}; // array cast desde atributo json
                    if (is_array($faseAnt) && !empty($faseAnt['observaciones_generales'])) {
                        // Si aún no existe la estructura (no hubo datos combinados), créala
                        if (!isset($fasesCombinadas[$i])) {
                            $fasesCombinadas[$i] = [
                                'fase'   => $i,
                                'titulo' => $faseAnt['titulo'] ?? "Fase $i",
                                'datos'  => [],
                            ];
                        }
                        // Copiar tal cual (puede ser string JSON o array; no lo tocamos)
                        $fasesCombinadas[$i]['observaciones_generales'] = $faseAnt['observaciones_generales'];
                    }
                }
            }

            // ----------------------------------------------------
            // LIMPIAR CONTADORES INTERNOS
            // ----------------------------------------------------
            foreach ($fasesCombinadas as &$fase) {
                unset($fase['id_counter']);
            }
            unset($fase);

            // Array indexado 0..9 para PDF (opcional)
            $fases = array_values($fasesCombinadas);

            // ----------------------------------------------------
            // CREAR NUEVA VERSIÓN DE DETALLE (PLAN FINAL OBSERVADO)
            // ----------------------------------------------------
            $detalle = new DetallePlan();
            $detalle->id_plan   = $idPlan;
            $detalle->id_tipo   = 2;
            $detalle->version   = $version;
            $detalle->id_estado = 8; // Observado

            for ($i = 1; $i <= 10; $i++) {
                $campo = "fase_$i";
                // Si no tenemos fase combinada, crear estructura vacía
                $detalle->$campo = $fasesCombinadas[$i] ?? [
                    'fase'   => $i,
                    'titulo' => "Fase $i",
                    'datos'  => [],
                    // No obs_generales porque no existían en detalleAnterior
                ];
            }

            // Auditoría
            $detalle->CreatorUserName     = $usuario->Usuario;
            $detalle->CreatorFullUserName = $usuario->Nombre;
            $detalle->CreatorIP           = $request->ip();
            $detalle->save();

            // ----------------------------------------------------
            // ACTUALIZAR ESTADO DEL PLAN FINAL Y FECHAS
            // ----------------------------------------------------
            if ((int) $plan->id_estado === 7) {
                $plan->id_estado = 8; // Observado
            }

            // NUEVO: si el plan ya fue presentado, marcar última modificación
            if (!empty($plan->fecha_presentacion)) {
                $plan->ultima_modificacion = now();
            }
            // (No tocamos fecha_presentacion)

            // ----------------------------------------------------
            // GENERAR PDF ACTUALIZADO
            // ----------------------------------------------------
            $unidad           = $plan->unidadOrganizativa->Nombre ?? 'Unidad no definida';
            $unidadAsociada   = $plan->catalogo->Nombre ?? 'Catálogo no definido';
            $responsable      = $plan->usuario->Nombre ?? 'Responsable no definido';
            $responsableActual = $usuario->Nombre ?? 'Responsable no definido';
            $anio             = now()->year;

            $tempPath = storage_path('app/temp/');
            File::ensureDirectoryExists($tempPath);

            $pdfVertical = PDF::loadView(
                'pdf.plan_portada',
                compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'responsableActual', 'anio', 'version')
            )->setPaper('A4', 'portrait');
            $pdfVertical->save("{$tempPath}vertical.pdf");

            $pdfHorizontal = PDF::loadView(
                'pdf.plan_horizontal',
                compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'anio', 'version')
            )->setPaper('A4', 'landscape');
            $pdfHorizontal->save("{$tempPath}horizontal.pdf");

            // Unir PDFs
            $pdf = new \setasign\Fpdi\Fpdi();
            foreach (['vertical.pdf', 'horizontal.pdf'] as $file) {
                $full      = $tempPath . $file;
                $pageCount = $pdf->setSourceFile($full);
                for ($i = 1; $i <= $pageCount; $i++) {
                    $tpl  = $pdf->importPage($i);
                    $size = $pdf->getTemplateSize($tpl);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tpl);
                }
            }

            $fileName    = "plan_{$plan->id_plan}_v{$version}.pdf";
            $rutaStorage = "reportes_planes/{$fileName}";
            Storage::disk('public')->put($rutaStorage, $pdf->Output('S'));

            $plan->Ubicacion = $rutaStorage;
            $plan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'mensaje' => 'Observaciones registradas correctamente.',
                'pdf_url' => asset("storage/{$rutaStorage}"),
                'version' => $version,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'error'   => 'Error al registrar observaciones',
                'detalle' => $e->getMessage(),
            ], 500);
        }
    }
}
