<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Certificado Convenio</title>
    <style>
        @font-face {
            font-family: 'NotoSansJP';
            src: url('{{ storage_path('fonts/NotoSansJP-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'NotoSans';
            src: url('{{ storage_path('fonts/NotoSans-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'NotoSansSC';
            /* Para el chino */
            src: url('{{ storage_path('fonts/NotoSansSC-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'NotoSansArabic';
            /* Para el árabe */
            src: url('{{ storage_path('fonts/NotoSansArabic-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'NotoSansBengali';
            /* Para el bengalí */
            src: url('{{ storage_path('fonts/NotoSansBengali-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }


        .texto {
            font-family: 'NotoSans';
            font-weight: 700;
        }

        .chino {
            font-family: 'NotoSansSC';
            font-weight: 700;
        }

        .arabe {
            font-family: 'NotoSansArabic';
            font-weight: 700;
        }

        .bengali {
            font-family: 'NotoSansBengali';
            font-weight: 700;
        }

        .japones {
            font-family: 'NotoSansJP';
            font-weight: 700;
        }

        body {
            font-family: 'Arial', sans-serif;

        }

        .watermarko {
            position: fixed;
            bottom: 90px;
            right: 10px;

            width: 200px;
            height: 200px;
        }

        .qr {
            position: fixed;
            bottom: 95px;
            right: 10px;

            width: 120px;
            height: 120px;
        }

        .watermark-center {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            /* Rotación en -45 grados */
            opacity: 0.2;
            max-width: 700px;
            max-height: 700px;
        }
    </style>
</head>

<body>
    <p></p>
    <p></p>
    <p></p>

    <div class="container-fluid" style="width: 650px;">
        <p></p>
        <p></p>
        <p></p>
        <h2 class="text-center" class="font-weight-bold" align="center" style="font-size: 15px;">FORMULARIO DEL EXAMEN
            DIAGNOSTICO REVALIDACION</h2>
        <p></p>

        <table style="border-collapse: collapse; width: 20%; float: left; margin-top: 0;font-size: 12px;">
            <tr>
                <td colspan="3" style="border: 1px solid black; text-align: center; padding: 5px;font-weight: bold;">
                    Fecha de emisión
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: center; padding: 5px;font-weight: bold;">Día</td>
                <td style="border: 1px solid black; text-align: center; padding: 5px;font-weight: bold;">Mes</td>
                <td style="border: 1px solid black; text-align: center; padding: 5px;font-weight: bold;">Año</td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: center; padding: 5px;">
                    {{ date('d', strtotime(now())) }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 5px;">
                    {{ date('m', strtotime(now())) }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 5px;">
                    {{ date('Y', strtotime(now())) }}</td>
            </tr>
        </table>
        @php
            $total = $alumos['notaoral'] * 0.25 + $alumos['notacomp'] * 0.75;

            $total = number_format($total, 2);
        @endphp

        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="lead" class="font-weight-bold" style="font-size: 13px;">I. INFORMACION DEL NIVEL ALCANZADO </p>
        <table
            style="border-collapse: collapse; width: 100%; float: left; margin-top: 0; border: 3px solid black; font-size: 12px;">
            <tr>
                <td colspan="2" style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">
                    NOTA FINAL EXAMEN
                    DIAGNOSTICO
                </td>
                <td colspan="2" style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">
                    NIVEL
                    CORRESPONDIENTE</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">SIGLA</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">SELECCIONE UNA
                    CASILLA</td>
            </tr>
            <tr>
                <td rowspan="2" style="border: 3px solid black; text-align: center; padding: 5px;"><strong>Examen
                        Automatizado 75%</strong>
                    <br> {{ $alumos['notacomp'] }}
                </td>
                <td rowspan="2" style="border: 3px solid black; text-align: center; padding: 5px;"><strong>Examen
                        Oral 25%</strong> <br> {{ $alumos['notaoral'] }}
                </td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">0-39</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">PRINCIPIANTE
                </td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">A1</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 0 && $total <= 39)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
            <tr>

                <td style="border: 3px solid black; text-align: center; padding: 5px;">40-49</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">BASICO</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">A2</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 40 && $total <= 49)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
            <tr>
                <td rowspan="4" colspan="2" style="border: 3px solid black; text-align: center; padding: 5px;">
                    <strong>FINAL</strong> <br> {{ $total }}
                </td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">50-59</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">INTERMEDIO</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">B1</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 50 && $total <= 59)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
            <tr>

                <td style="border: 3px solid black; text-align: center; padding: 5px;">60-79</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">INTERMEDIO-ALTO
                </td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">B2</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 60 && $total <= 79)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
            <tr>

                <td style="border: 3px solid black; text-align: center; padding: 5px;">80-89</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">DOMINIO
                    OPERATIVO EFICAZ</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">C1</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 80 && $total <= 89)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
            <tr>

                <td style="border: 3px solid black; text-align: center; padding: 5px;">90-100</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;font-weight: bold;">MAESTRIA</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">C2</td>
                <td style="border: 3px solid black; text-align: center; padding: 5px;">
                    @if ($total >= 90 && $total <= 100)
                        <img src="images/check.png" alt="Check" width="20" height="20">
                    @endif
                </td>
            </tr>
        </table>
        <p class="lead" class="font-weight-bold" style="font-size: 12px;">*Aprobación con nota mayor a 6.0/10,00 </p>
        <p class="lead" class="font-weight-bold" style="font-size: 13px;">II. INFORMACION DEL ESTUDIANTE </p>
        <table
            style="border-collapse: collapse; width: 100%; float: left; margin-top: 0; border: 3px solid black;font-size: 12px;">
            <tr>
                <td style="border: 1px solid black; text-align: left; padding: 5px;"><strong>1ER APELLIDO:</strong>
                    {{ strtoupper($alumos['paterno']) }}</td>
                <td style="border: 1px solid black; text-align: left; padding: 5px;"><strong>2do APELLIDO:</strong>
                    {{ strtoupper($alumos['materno']) }}</td>
            </tr>
            <tr>
                <td colspan="2" style="border: 1px solid black; text-align: left; padding: 5px;">
                    <strong>NOMBRES:</strong>
                    {{ strtoupper($alumos['nombre']) }}
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: left; padding: 5px;"><strong>No.CI: </strong>
                    {{ $alumos['ci'] }}</td>
                <td style="border: 1px solid black; text-align: left; padding: 5px;"><strong>GESTION:</strong>
                    {{ $alumos['gestion'] }}
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid black; text-align: left; padding: 5px;"><strong>UNIDAD ACADEMICA:</strong>
                    {{ $UnidadAcademica['Alias'] }}
                </td>
                <td style="border: 1px solid black; text-align: left; padding: 5px;">
                    <strong>CARRERA:</strong>{{ $Carrera }}
                </td>
            </tr>
        </table>
        <table style="border-collapse: collapse; width: 100%; float: left; margin-top: 300px; font-size: 12px;">
            <tr>
                <td style=" text-align: center; padding: 5px;"><strong>FIRMA DEL ESTUDIANTE</strong>
                </td>
                <td style=" text-align: center; padding: 5px;"><strong>FIRMA DEL COORDINADOR</strong></td>
            </tr>
        </table>

    </div>

</body>

</html>
