<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\Plan;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use setasign\Fpdi\Fpdi;

class PlanReporteController extends Controller
{
    public function generar($id)
    {
        $plan = Plan::findOrFail($id);

        // Carga nombre de unidad y usuario si necesitas
        $unidad = Auth::user()->unidadOrganizativa->Nombre ?? 'Unidad no definida';
        $responsable = Auth::user()->Nombre;

        $anio = Carbon::now()->year;
        $version = '1';

        $pdfName = "plan_reporte_{$plan->id_plan}.pdf";
        $folder = public_path('storage/plan');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0777, true);
        }

        // Vista Blade personalizada
        $pdf = PDF::loadView('pdf.plan_portada', [
            'plan' => $plan,
            'unidad' => $unidad,
            'responsable' => $responsable,
            'anio' => $anio,
            'version' => $version,
        ])->setPaper('A4');

        $pdf->save("{$folder}/{$pdfName}");

        // Guarda ubicación en tabla
        $plan->Ubicacion = $pdfName;
        $plan->save();

        return response()->file("{$folder}/{$pdfName}", [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdfName . '"',
        ]);
    }
    // app/Http/Controllers/TuControlador.php

    public function generarReporteGeneral()
    {
        // 🚀 MEJORA: Usar 'with' para Eager Loading.
        // Esto precarga las relaciones 'unidadOrganizativa' y 'usuario',
        // evitando múltiples consultas a la base de datos y mejorando drásticamente el rendimiento.
        $planes = Plan::with(['unidadOrganizativa', 'usuario'])
            ->where('id_estado', 9)
            ->get();



        // Por esto:
        $fechaGeneracion = now()->format('d/m/Y');
        $anio = now()->year;

        $pdfName = "reporte_general_planes_aprobados.pdf";
        $folder = public_path('storage/plan');

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0777, true);
        }

        $pdf = PDF::loadView('pdf.reporte_general_planes', [
            'planes' => $planes,
            'fechaGeneracion' => $fechaGeneracion,
            'anio' => $anio,
        ])->setPaper('A4', 'portrait');

        // Guardar y mostrar el PDF
        $pdf->save("{$folder}/{$pdfName}");

        return response()->file("{$folder}/{$pdfName}", [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdfName . '"',
        ]);
    }
    public function generarTemporalDesdePlanes(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['error' => 'Sin planes'], 400);
        }

        $fasesCombinadas = [];
        $primerPlan = null;

        foreach ($ids as $id) {
            $detalle = \App\Models\DetallePlan::where('id_plan', $id)->orderByDesc('version')->first();
            if (!$detalle) continue;

            // Obtener el plan completo con relaciones
            $planActual = \App\Models\Plan::with(['catalogo', 'unidadOrganizativa', 'usuario'])->find($id);
            if (!$primerPlan) {
                $primerPlan = $planActual;
            }

            // Obtener unidad asociada de este plan
            $unidadAsociadaActual = isset($planActual) && isset($planActual->catalogo) ? $planActual->catalogo->Nombre : 'Catálogo no definido';

            // Recorrer fases
            for ($i = 1; $i <= 10; $i++) {
                $fase = $detalle->{"fase_$i"};
                if (!$fase || !is_array($fase)) continue;

                $datosFase = $fase['datos'] ?? [];
                $tituloFase = $fase['titulo'] ?? "Fase $i";

                // Agregar unidadAsociada a cada persona si no la tiene
                foreach ($datosFase as &$dato) {
                    if (!isset($dato['unidadAsociada'])) {
                        $dato['unidadAsociada'] = $unidadAsociadaActual;
                    }
                }
                unset($dato); // Limpieza de referencia

                // Crear estructura si no existe
                if (!isset($fasesCombinadas[$i])) {
                    $fasesCombinadas[$i] = [
                        'fase' => $i,
                        'titulo' => $tituloFase,
                        'datos' => [],
                    ];
                }

                // Unir los datos
                $fasesCombinadas[$i]['datos'] = array_merge(
                    $fasesCombinadas[$i]['datos'],
                    $datosFase
                );
            }
        }

        $fases = array_values($fasesCombinadas);

        // Datos base tomados del primer plan
        $unidad = $primerPlan->unidadOrganizativa->Nombre ?? 'Unidad no definida';
        $unidadAsociada = $primerPlan->catalogo->Nombre ?? 'Catálogo no definido';
        $responsable = $primerPlan->usuario->Nombre ?? 'Responsable no definido';
        $responsableActual = Auth::user()->Nombre ?? 'Responsable no definido';
        $anio = now()->year;
        $version = 'TEMP';

        $tempPath = storage_path('app/temp/');
        File::ensureDirectoryExists($tempPath);

        // PDF vertical
        $pdfVertical = PDF::loadView('pdf.plan_portada', compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'responsableActual', 'anio', 'version'))
            ->setPaper('A4', 'portrait');
        $pdfVertical->save($tempPath . 'vertical.pdf');

        // PDF horizontal
        $pdfHorizontal = PDF::loadView('pdf.plan_horizontal', compact('fases', 'unidad', 'unidadAsociada', 'responsable', 'anio', 'version'))
            ->setPaper('A4', 'landscape');
        $pdfHorizontal->save($tempPath . 'horizontal.pdf');

        // Fusionar PDF vertical + horizontal
        $pdf = new \setasign\Fpdi\Fpdi();
        foreach (['vertical.pdf', 'horizontal.pdf'] as $file) {
            $filePath = $tempPath . $file;
            $pageCount = $pdf->setSourceFile($filePath);
            for ($i = 1; $i <= $pageCount; $i++) {
                $tpl = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($tpl);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tpl);
            }
        }

        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="reporte_combinado.pdf"',
        ]);
    }



    public function generarTemporal(Request $request)
    {
        $fases = $request->input('fases', []);

        $unidad = Auth::user()->unidadOrganizativa->Nombre ?? 'Unidad no definida';
        $unidadAsociada = Auth::user()->catalogo->Nombre ?? 'Unidad no definida';
        $responsable = Auth::user()->Nombre ?? 'Responsable no definido';
        $anio = now()->year;
        $version = 'TEMP';

        $tempPath = storage_path('app/temp/');
        if (!File::exists($tempPath)) {
            File::makeDirectory($tempPath, 0777, true);
        }

        // === 1. PDF vertical (portada + intro)
        $pdfVertical = PDF::loadView('pdf.plan_portada', [
            'fases' => $fases,
            'unidad' => $unidad,
            'unidadAsociada' => $unidadAsociada,
            'responsable' => $responsable,
            'anio' => $anio,
            'version' => $version,
        ])->setPaper('A4', 'portrait');

        $verticalPath = $tempPath . 'vertical.pdf';
        $pdfVertical->save($verticalPath);

        // === 2. PDF horizontal (contenido equipo, etc.)
        $pdfHorizontal = PDF::loadView('pdf.plan_horizontal', [
            'fases' => $fases,
            'unidad' => $unidad,
            'unidadAsociada' => $unidadAsociada,
            'responsable' => $responsable,
            'anio' => $anio,
            'version' => $version,
        ])->setPaper('A4', 'landscape');

        $horizontalPath = $tempPath . 'horizontal.pdf';
        $pdfHorizontal->save($horizontalPath);

        // === 3. Fusionar PDFs con FPDI
        $pdf = new Fpdi();
        foreach ([$verticalPath, $horizontalPath] as $file) {
            $pageCount = $pdf->setSourceFile($file);
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
            }
        }

        // === 4. Devolver al navegador
        return response($pdf->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="reporte_temporal.pdf"',
        ]);
    }
}
