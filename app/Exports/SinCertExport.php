<?php

namespace App\Exports;

use App\Models\Alumno;
use App\Models\Emidb;
use App\Models\RelacionCarrera;
use GuzzleHttp\Client;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Events\AfterSheet;

class SinCertExport implements FromView, WithEvents, WithStyles
{

    public function view(): View
    {
        $relacioncarreraIds = RelacionCarrera::where('persona_id', Auth::user()->id)->pluck('carrera_id');
        $unidadAcademica = Auth::user()->UnidadAcademica;
        $carrera = Auth::user()->Carrera;

        $unidadAcademica = Auth::user()->UnidadAcademica;
        $tokenSaga = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIzIiwianRpIjoiZjI4MTZiNzY4ZWJkMDA1ZDQ4NGU0YjI2MzM5NjZjMmYxOGM5MWY2ZGRmNGY1OTAwNjE3ZWViYzUxMThiNGM5ZTJhNTcyNjgwYWFhMmE4MzIiLCJpYXQiOjE2ODkyMDMwMTAuNzg5NzQ2LCJuYmYiOjE2ODkyMDMwMTAuNzg5NzQ5LCJleHAiOjE2ODkyMDQ4MTAuNzUxMzMxLCJzdWIiOiIiLCJzY29wZXMiOltdfQ.BMEqOs1zhrEKWlR-25_i_TNEQg2dGmEggkkmI1QDBlj8tWrEJroVh54x4kguuF8E_fW_cjS1Rm9Z1uGfaywmyOWNAyFVYdx0-UA0jDhfj5YQ-yItmtGh1DkU3cgXpD7UYNbZOTQDrczhL6NDHvi2ao5UnyDWnHv_M7v1BK6Ek4BbMz4xwBQBVKgEWv1MKt6Ycai0qtitVBDGgJ0DDUok-hX01_sCL7Dy4Hdzy6TqX8ehQnznPxBdSHQxfouxBOx1N_t5soHjhzmHt55fEAx-pI5YAB-2ZFBpcsTbrLE2WhxbptQ6oijUvxz-QtyjrnPvDFFGnaAG6pbPMnjkx8ftT2OH0RhPud3VPoYOBtVPjnrATB-veFxZI-B1hdg_szbsvdNfkeu8Fg1P10LEQP5MR8BxKQ4z4O0JBobJS1ve79zWGsTpXKloJas7oI8sCIP-aKH0UDXnClKudn-ABfhL9RfUov4PpN25Qph5GQDdU1gQtU09hngdZVBB1DjRQ1ZGtS43p7bod-yodhmkkSp--1hNeH3dF9Hm7Jm3r8yk_xPynSdaQQbckwgOH0T8zeX-uork9tyvJ7Cylb3z5vO_YPedXkqFHGgLiwFo384lx3EXFyxPhgIkQPKnGHtOmz7XfGbcfPzZI8UTfkaWsXUcB3tqSjyKp5meMp7rT-ZriS4";
        $accessToken = 'Bearer ' . $tokenSaga;
        $url_saga = 'http://sagapi.emi.edu.bo'; //poner url
        $client3 = new Client([
            'base_uri' => $url_saga,
            'timeout'  => 10.0,
            'verify' => true,
            'headers' =>  [
                'Authorization' => $accessToken,
                'Content-Type' => 'application/json',
                'Accept-Encoding' => 'gzip, deflate, br',
            ]
        ]);
        $parametros = [
            'idUnidadAcademica' =>  $unidadAcademica - 1,
            'idEspecialidad' => 3,
        ];
        try {
            $response = $client3->request('GET', '/alumnos', [
                'query' => $parametros
            ]);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // manejar la excepción
        }

        $data = json_decode($response->getBody()->getContents(), true);
        $alumnos = collect($data['data'])->map(function ($item) {
            return (object)[
                'id' => $item['idAlumno'],
                'ci' => $item['CI'],
                'paterno' => $item['ApPaterno'],
                'materno' => $item['ApMaterno'],
                'nombre' => $item['Nombre'],
                'carrera' => $item['Especialidad'],
                'UnidadAcademica' => $item['idUnidadAcademica'],
            ];
        });

        return view('exports.certificadosin', [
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
