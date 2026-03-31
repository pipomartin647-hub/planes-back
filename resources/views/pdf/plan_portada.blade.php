<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        /* ========== PORTADA ========== */
        .portada {
            position: relative;
            width: 100%;
            height: 100vh;
            text-align: center;
            box-sizing: border-box;
        }

        .bloque-color {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 50%;
            background-color: #a91d58;
            z-index: 0;
        }

        .logo {
            position: absolute;
            top: 2cm;
            left: 2cm;
            width: 100px;
            z-index: 2;
        }

        .titulo-principal {
            margin-top: 5cm;
            font-size: 14pt;
            font-weight: bold;
            color: #a91d58;
            z-index: 2;
            position: relative;
        }

        .unidad {
            background-color: #a91d58;
            color: white;
            font-size: 18pt;
            font-weight: bold;
            padding: 1cm;
            margin: 2cm auto;
            width: 80%;
            border-top: 2px solid white;
            border-bottom: 2px solid white;
            z-index: 2;
            position: relative;
        }

        .footer {
            color: white;
            font-size: 10pt;
            position: absolute;
            bottom: 2cm;
            width: 100%;
            text-align: center;
            z-index: 2;
        }

        .preliminar {
            position: absolute;
            transform: rotate(-45deg);
            font-size: 6em;
            opacity: 0.15;
            color: red;
            top: 35%;
            left: 5%;
            z-index: 1;
        }

        /* ========== SEGUNDA PÁGINA ========== */
        .page-break {
            page-break-before: always;
        }

        .contenido {
            margin: 3cm 2.5cm 2cm 2.5cm;
            position: relative;
            font-size: 11pt;
        }

        .intro-logo {
            width: 200px;
            /* Cambia el tamaño a uno más grande */
            position: absolute;
            top: 0;
            left: 0;
        }

        .intro-codigo {
            position: absolute;
            top: 0;
            right: 0;
            font-size: 10pt;
            text-align: right;
        }

        .intro-codigo img {
            width: 80px;
            margin-top: 5px;
        }

        .titulo-intro {
            text-align: center;
            font-weight: bold;
            margin-top: 2cm;
            margin-bottom: 1cm;
            font-size: 12pt;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 0.3cm 0;
        }

        .texto-intro {
            text-align: justify;
            line-height: 1.5em;
        }

        .tabla {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }

        .tabla th,
        .tabla td {
            border: 1px solid black;
            padding: 6px 10px;
            text-align: left;
        }

        .preliminar2 {
            position: absolute;
            transform: rotate(-45deg);
            font-size: 6em;
            opacity: 0.1;
            color: red;
            top: 40%;
            left: 5%;
            z-index: 0;
        }

        /* Página horizontal (landscape) */
        @page landscape {
            size: A4 landscape;
            margin: 0;
        }

        .landscape {
            page: landscape;
        }
    </style>
</head>

<body>

    {{-- PORTADA --}}
    <div class="portada">
        <div class="bloque-color"></div>
        <div class="preliminar">PRELIMINAR</div>
        <img src="{{ public_path('images/logopislea.PNG') }}" class="logo" alt="Logo PISLEA"
            style="width: 200px; height: auto;">
        <div class="titulo-principal">
            PLAN DE IMPLEMENTACIÓN DE <br>
            SOFTWARE LIBRE Y ESTÁNDARES ABIERTOS
        </div>
        <div class="unidad">
            {{ strtoupper($unidad) }}
        </div>
        <div class="footer">
            <p><strong>Versión:</strong> {{ $version }} - {{ $anio }}</p>
            <p><strong>Responsable del Plan:</strong> {{ $responsable }}</p>
        </div>
    </div>

    {{-- SEGUNDA PÁGINA --}}
    <div class="page-break"></div>

    <div class="contenido">
        <div class="preliminar2">PRELIMINAR</div>

        <!-- INTRO ESTILO PROFESIONAL -->
        <table width="100%" style="border-collapse: collapse; margin-bottom: 10px;">
            <tr>
                <!-- Logo a la izquierda -->
                <td style="width: 25%; vertical-align: top;">
                    <img src="{{ public_path('images/logopislea.PNG') }}" alt="Logo" style="height: 50px;">
                </td>

                <!-- Texto + QR alineados horizontalmente -->
                <td style="width: 75%; vertical-align: top;">
                    <table width="100%">
                        <tr>
                            <!-- Texto del código -->
                            <td style="text-align: right; font-size: 10px; padding-right: 10px;">
                                Versión de documento: 1<br>
                                Este documento fue creado para la presentación del Plan Institucional PISLEA<br>
                                compruebe la autenticidad escaneando el código QR
                            </td>

                            <!-- Código QR -->
                            <td style="text-align: right; width: 70px;">
                                <img src="{{ public_path('images/qr_p.png') }}" alt="QR Code" style="height: 60px;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- TÍTULO CENTRADO -->
        <table width="100%" style="border-top: 1px solid black; border-bottom: 1px solid black;">
            <tr>
                <td style="text-align: center; font-weight: bold; font-size: 14px; padding: 6px 0;">
                    PLAN DE IMPLEMENTACIÓN DE SOFTWARE LIBRE Y ESTÁNDARES ABIERTOS
                </td>
            </tr>
        </table>


        <div class="texto-intro">
            En el presente documento corresponde al <strong>Plan de Implementación de Software Libre y Estándares
                Abiertos (PISLEA)</strong> elaborado por <strong>{{ $unidad }}</strong>, con el propósito de
            fomentar la adopción de tecnologías que promuevan la <strong>interoperabilidad</strong>, la
            <strong>transparencia</strong> y la <strong>reducción de costos</strong> en la administración pública.
        </div>

        <h4>Historial del plan</h4>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Estado</th>
                    <th>Responsable</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>BORRADOR</td>
                    <td>
                        {{ isset($responsableActual)
                            ? $responsableActual
                            : (isset($fases[0]['datos'][0])
                                ? $fases[0]['datos'][0]['nombres'] . ' ' . $fases[0]['datos'][0]['apellidos']
                                : '---') }}
                    </td>
                    <td>{{ date('d/m/Y') }}</td>
                </tr>

            </tbody>

        </table>
    </div>
</body>

</html>
