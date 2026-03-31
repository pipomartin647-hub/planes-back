<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Planes PISLEA Aprobados</title>
    <style>
        @page {
            margin: 2.5cm 2cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            color: #333;
        }

        .header,
        .footer {
            position: fixed;
            left: 0;
            right: 0;
            width: 100%;
        }

        .header {
            top: -2cm;
            height: 1.5cm;
        }

        .footer {
            bottom: -2cm;
            height: 1.5cm;
            font-size: 8pt;
            color: #777;
        }

        .footer .page-number:before {
            content: "Página " counter(page);
        }

        hr {
            border: 0;
            border-top: 1px solid #a91d58;
        }

        .main-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            color: #a91d58;
            /* Color vino directo */
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 10pt;
            margin-bottom: 20px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .content-table th,
        .content-table td {
            border: 1px solid #ccc;
            /* Borde visible */
            padding: 8px;
            text-align: left;
        }

        .content-table th {
            /* ✅ CORRECCIÓN FINAL: Color de fondo aplicado directamente */
            background-color: #a91d58;
            color: white;
            font-weight: bold;
        }

        .content-table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
            /* Color para filas alternas */
        }
    </style>
</head>

<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%;">
                    <img src="{{ public_path('images/logopislea.PNG') }}" alt="Logo" style="height: 50px;">
                </td>
                <td style="width: 80%; text-align: right; vertical-align: middle;">
                    <span style="font-size: 9pt;">Plan Institucional PISLEA</span><br>
                    <span style="font-size: 8pt; color: #555;">Documento generado el: {{ $fechaGeneracion }}</span>
                </td>
            </tr>
        </table>
        <hr style="margin-top: 5px;">
    </div>

    <div class="footer">
        <hr style="margin-bottom: 5px;">
        <table style="width: 100%;">
            <tr>
                <td style="text-align: left;">Reporte General de Planes Aprobados - {{ $anio }}</td>
                <td style="text-align: right;" class="page-number"></td>
            </tr>
        </table>
    </div>

    <main>
        <div class="main-title">Reporte de Planes Aprobados</div>
        <div class="subtitle">Listado oficial de planes institucionales que han cumplido los criterios de aprobación.
        </div>

        <table class="content-table">
            <thead>
                <tr>
                    <th>Nombre del Plan</th>
                    <th>Unidad Organizativa</th>
                    <th>Responsable</th>
                    <th>Fecha de Presentación</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($planes as $plan)
                    <tr>
                        <td>{{ $plan->Nombre }}</td>
                        <td>{{ $plan->unidadOrganizativa->Nombre ?? 'No definida' }}</td>
                        <td>{{ $plan->usuario->Nombre ?? 'No definido' }}</td>
                        <td>{{ $plan->updated_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">No se encontraron planes aprobados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>

</html>
