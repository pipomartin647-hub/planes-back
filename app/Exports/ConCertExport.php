<?php

namespace App\Exports;

use App\Models\Alumno;
use App\Models\Emidb;
use App\Models\RelacionCarrera;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Events\AfterSheet;

class ConCertExport implements FromView, WithEvents, WithStyles
{
    public function view(): View
    {
        $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $carrera = Auth::user()->Carrera;


        if (Auth::user()->Rol == 3) {
            $alumnos = Alumno::with(['carrera'])
                ->whereIn('Carrera', $relacioncarreraIds)
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        } elseif (Auth::user()->Rol == 4) {
            $alumnos = Alumno::where('UnidadAcademica', $unidadAcademica)
                ->where('Carrera', $carrera)
                ->orderBy('id')
                ->get();
        } else {
            $alumnos = Alumno::with(['carrera'])
                ->where('UnidadAcademica', $unidadAcademica)
                ->orderBy('id')
                ->get();
        }

        return view('exports.certificadocon', [
            'alumnos' => $alumnos
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            2 => ['font' => ['bold' => true]],
            'A1:I2' => ['font' => ['size' => 12, 'bold' => true, 'underline' => 'single']],
            'A2:E2' => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0070C0']]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:E' . $event->sheet->getHighestRow())
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
                $event->sheet->getDelegate()->setAutoFilter('A2:E' . $event->sheet->getHighestRow());

                foreach (range('A', 'E') as $columnID) {
                    $event->sheet->getDelegate()->getColumnDimension($columnID)->setAutoSize(true);
                }
            },
        ];
    }
}
