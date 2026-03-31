<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Certificado Supletorio</title>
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
            font-size: 12pt;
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
            bottom: 105px;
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
    <p></p>
    <p></p>
    <p></p>
    <div class="container-fluid" style="width: 16cm;">

        <p class="text-right">CENTRO DE IDIOMAS {{ strtoupper($UnidadAcademica['Sigla']) }} CRT. No.
            {{ sprintf('%03d', $alumos['id_anterior']) + 1 }}/{{ $alumos['gestion'] }}
        </p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-center" class="font-weight-bold" align="center"
            style="font-family: 'Arial Black', sans-serif; font-size: 18pt;">CERTIFICADO SUPLETORIO</p>
        <p></p>
        <p></p>
        <p class="text-justify" style="font-size: 10pt; line-height: 1;">
            EL SUSCRITO COORDINADOR DEL CENTRO DE IDIOMAS DE LA ESCUELA MILITAR DE INGENIERÍA “MCAL, ANTONIO JOSÉ DE
            SUCRE”,</p>
        <p></p>
        <p class="lead" class="font-weight-bold" style="font-size: 14pt;">CERTIFICA: </p>

        @php
            $nota_o = isset($alumos['nota_o']) ? $alumos['nota_o'] : null;

            $total = 0;

            if ($nota_o !== null && $nota_o != 0) {
                // Si nota_o no es null y no es igual a 0, calcular el total usando la fórmula correspondiente
                $total = $nota_o * 0.25 + $alumos['nota_d'] * 0.75;
            } else {
                // Si nota_o es null o igual a 0, asignar el valor de nota_d a total
                $total = $alumos['nota_d'];
            }
            $total = number_format($total, 2);
        @endphp
        <p class="text-justify" style="text-indent: 5em; line-height: 1;">Que, <strong>
                {{ strtoupper($alumos['nombre']) }}
                {{ strtoupper($alumos['paterno']) }} {{ strtoupper($alumos['materno']) }}</strong>, con Cédula de
            identidad No. {{ $alumos['ci'] }}, de acuerdo a registro No.
            {{ sprintf('%03d', $alumos['cite']) }}/{{ date('Y', strtotime($alumos['created_at'])) }} de
            fecha {{ date('d', strtotime($alumos['created_at'])) }} de @php

                $monthNum = date('m', strtotime($alumos['created_at']));
                switch ($monthNum) {
                    case 1:
                        $monthNameSpanish = 'Enero';
                        break;

                    case 2:
                        $monthNameSpanish = 'Febrero';
                        break;

                    case 3:
                        $monthNameSpanish = 'Marzo';
                        break;

                    case 4:
                        $monthNameSpanish = 'Abril';
                        break;

                    case 5:
                        $monthNameSpanish = 'Mayo';
                        break;
                    case 6:
                        $monthNameSpanish = 'Junio';
                        break;
                    case 7:
                        $monthNameSpanish = 'Julio';
                        break;
                    case 8:
                        $monthNameSpanish = 'Agosto';
                        break;
                    case 9:
                        $monthNameSpanish = 'Septiembre';
                        break;
                    case 10:
                        $monthNameSpanish = 'Octubre';
                        break;
                    case 11:
                        $monthNameSpanish = 'Noviembre';
                        break;
                    case 12:
                        $monthNameSpanish = 'Diciembre';
                        break;
                }
                echo $monthNameSpanish;

            @endphp de
            {{ date('Y', strtotime($alumos['created_at'])) }} ha sido certificado en el Nivel
            @if ($Idioma->id == 2)
                @if ($total < 40)
                    <strong>A1-</strong><span class="chino"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="chino"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="chino"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="chino"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="chino"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="chino"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @elseif ($Idioma->id == 4)
                @if ($total < 40)
                    <strong>A1-</strong><span class="arabe"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="arabe"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="arabe"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="arabe"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="arabe"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="arabe"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @elseif ($Idioma->id == 5)
                @if ($total < 40)
                    <strong>A1-</strong><span class="bengali"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="bengali"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="bengali"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="bengali"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="bengali"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="bengali"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @else
                @if ($total < 40)
                    <strong>A1-</strong><span class="texto">{{ $Idioma->A1 }}</span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="texto"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="texto"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="texto"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="texto"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="texto"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @endif
            , por la EMI. Obteniendo la siguiente calificacion:
        </p>

        <p class="text-center" class="font-weight-bold" align="center">{{ $total }}/100</p>

        <p class="text-justify" style="text-indent: 5em;line-height: 1; ">Correspondiendole el siguiente nivel según el
            Marco Común Europeo de Referencia de
            Idiomas (MCER):</p>

        @if ($Idioma->id == 2)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="chino"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="chino"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="chino"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="chino"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="chino"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="chino"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @elseif ($Idioma->id == 4)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="arabe"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="arabe"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="arabe"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="arabe"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="arabe"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="arabe"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @elseif ($Idioma->id == 5)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="bengali"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="bengali"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="bengali"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="bengali"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="bengali"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="bengali"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @else
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="texto">{{ $Idioma->A1 }}</span>
                @elseif ($total < 50)
                    A2-<span class="texto"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="texto"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="texto"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="texto"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="texto"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @endif

        {{-- <p class="text-justify" style="text-indent: 5em; ">Es cuanto tengo a bien certificar en honor a la verdad para
            los fines consiguientes.</p> --}}
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p align="right">{{ $UnidadAcademica['Alias'] }}, {{ date('d') }} de
            @php
                setlocale(LC_TIME, 'es_ES'); // Establecer el idioma a español
                $monthNameSpanish = date('F');
                $monthNameSpanish = [
                    'January' => 'enero',
                    'February' => 'febrero',
                    'March' => 'marzo',
                    'April' => 'abril',
                    'May' => 'mayo',
                    'June' => 'junio',
                    'July' => 'julio',
                    'August' => 'agosto',
                    'September' => 'septiembre',
                    'October' => 'octubre',
                    'November' => 'noviembre',
                    'December' => 'diciembre',
                ][$monthNameSpanish];
                echo ucfirst($monthNameSpanish);
            @endphp
            de {{ date('Y') }}
        </p>
        <p></p>
        <p></p>

        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-break" align="center" style="margin-top:-5; margin-bottom:-5;">
            {{ $coordinador }}




        <p class="text-break" class="font-weight-bold" align="center"
            style="margin-top:-5; margin-bottom:-5;font-size: 11pt;">
            COORDINADOR DEL CENTRO DE IDIOMAS</p>
        <p class="text-break" class="font-weight-bold" align="center"
            style="margin-top:-5; margin-bottom:-5;font-size: 11pt;"> UNIDAD
            ACADEMICA {{ strtoupper($UnidadAcademica['Alias']) }}</p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-justify" style="font-size: 9pt;">Nota.- El presente certificado es de uso interno y exclusivo de
            la Escuela Militar de Ingenieria, mismo que tiene una vigencia de dos años
            a
            partir de la fecha de emisión</p>
        <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeString) }}" class="qr" alt="QR Code">

    </div>
    <div style="page-break-after: always;"></div>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <p></p>
    <img src="images/recibi.png" class="watermarko" alt="Marca de agua">
    <div class="container-fluid" style="width: 16cm;">

        <p class="text-right">CENTRO DE IDIOMAS {{ strtoupper($UnidadAcademica['Sigla']) }} CRT. No.
            {{ sprintf('%03d', $alumos['id_anterior']) + 1 }}/{{ $alumos['gestion'] }}
        </p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-center" class="font-weight-bold" align="center"
            style="font-family: 'Arial Black', sans-serif; font-size: 18pt;">CERTIFICADO SUPLETORIO</p>
        <p></p>
        <p></p>
        <p class="text-justify" style="font-size: 10pt; line-height: 1;">
            EL SUSCRITO COORDINADOR DEL CENTRO DE IDIOMAS DE LA ESCUELA MILITAR DE INGENIERÍA “MCAL, ANTONIO JOSÉ DE
            SUCRE”,</p>
        <p></p>
        <p class="lead" class="font-weight-bold" style="font-size: 14pt;">CERTIFICA: </p>
        @php
            $nota_o = isset($alumos['nota_o']) ? $alumos['nota_o'] : null;

            $total = 0;

            if ($nota_o !== null && $nota_o != 0) {
                // Si nota_o no es null y no es igual a 0, calcular el total usando la fórmula correspondiente
                $total = $nota_o * 0.25 + $alumos['nota_d'] * 0.75;
            } else {
                // Si nota_o es null o igual a 0, asignar el valor de nota_d a total
                $total = $alumos['nota_d'];
            }
            $total = number_format($total, 2);
        @endphp

        <p class="text-justify" style="text-indent: 5em; line-height: 1;">Que, <strong>
                {{ strtoupper($alumos['nombre']) }}
                {{ strtoupper($alumos['paterno']) }} {{ strtoupper($alumos['materno']) }}</strong>, con Cédula de
            identidad No. {{ $alumos['ci'] }}, de acuerdo a registro No.
            {{ sprintf('%03d', $alumos['cite']) }}/{{ date('Y', strtotime($alumos['created_at'])) }} de
            fecha {{ date('d', strtotime($alumos['created_at'])) }} de @php

                $monthNum = date('m', strtotime($alumos['created_at']));
                switch ($monthNum) {
                    case 1:
                        $monthNameSpanish = 'Enero';
                        break;

                    case 2:
                        $monthNameSpanish = 'Febrero';
                        break;

                    case 3:
                        $monthNameSpanish = 'Marzo';
                        break;

                    case 4:
                        $monthNameSpanish = 'Abril';
                        break;

                    case 5:
                        $monthNameSpanish = 'Mayo';
                        break;
                    case 6:
                        $monthNameSpanish = 'Junio';
                        break;
                    case 7:
                        $monthNameSpanish = 'Julio';
                        break;
                    case 8:
                        $monthNameSpanish = 'Agosto';
                        break;
                    case 9:
                        $monthNameSpanish = 'Septiembre';
                        break;
                    case 10:
                        $monthNameSpanish = 'Octubre';
                        break;
                    case 11:
                        $monthNameSpanish = 'Noviembre';
                        break;
                    case 12:
                        $monthNameSpanish = 'Diciembre';
                        break;
                }
                echo $monthNameSpanish;

            @endphp de
            {{ date('Y', strtotime($alumos['created_at'])) }} ha sido certificado en el Nivel
            @if ($Idioma->id == 2)
                @if ($total < 40)
                    <strong>A1-</strong><span class="chino"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="chino"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="chino"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="chino"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="chino"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="chino"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @elseif ($Idioma->id == 4)
                @if ($total < 40)
                    <strong>A1-</strong><span class="arabe"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="arabe"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="arabe"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="arabe"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="arabe"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="arabe"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @elseif ($Idioma->id == 5)
                @if ($total < 40)
                    <strong>A1-</strong><span class="bengali"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="bengali"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="bengali"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="bengali"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="bengali"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="bengali"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @else
                @if ($total < 40)
                    <strong>A1-</strong><span class="texto">{{ $Idioma->A1 }}</span>
                @elseif ($total < 50)
                    <strong>A2-</strong><span class="texto"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    <strong>B1-</strong><span class="texto"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    <strong>B2-</strong><span class="texto"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    <strong>C1-</strong><span class="texto"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    <strong>C2-</strong><span class="texto"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            @endif
            , por la EMI. Obteniendo la siguiente calificacion:
        </p>

        <p class="text-center" class="font-weight-bold" align="center">{{ $total }}/100</p>

        <p class="text-justify" style="text-indent: 5em;line-height: 1; ">Correspondiendole el siguiente nivel según
            el
            Marco Común Europeo de Referencia de
            Idiomas (MCER):</p>

        @if ($Idioma->id == 2)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="chino"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="chino"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="chino"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="chino"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="chino"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="chino"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @elseif ($Idioma->id == 4)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="arabe"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="arabe"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="arabe"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="arabe"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="arabe"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="arabe"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @elseif ($Idioma->id == 5)
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="bengali"> {{ $Idioma->A1 }} </span>
                @elseif ($total < 50)
                    A2-<span class="bengali"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="bengali"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="bengali"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="bengali"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="bengali"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @else
            <p class="text-center" class="font-weight-bold" align="center">
                @if ($total < 40)
                    A1-<span class="texto">{{ $Idioma->A1 }}</span>
                @elseif ($total < 50)
                    A2-<span class="texto"> {{ $Idioma->A2 }} </span>
                @elseif ($total < 60)
                    B1-<span class="texto"> {{ $Idioma->B1 }} </span>
                @elseif ($total < 80)
                    B2-<span class="texto"> {{ $Idioma->B2 }} </span>
                @elseif ($total < 90)
                    C1-<span class="texto"> {{ $Idioma->C1 }} </span>
                @elseif ($total >= 90)
                    C2-<span class="texto"> {{ $Idioma->C2 }} </span>
                @else
                    NO EXISTE UN DENOMINATIVO
                @endif
            </p>
        @endif

        {{-- <p class="text-justify" style="text-indent: 5em; ">Es cuanto tengo a bien certificar en honor a la verdad para
            los fines consiguientes.</p> --}}
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p align="right">{{ $UnidadAcademica['Alias'] }}, {{ date('d') }} de
            @php
                setlocale(LC_TIME, 'es_ES'); // Establecer el idioma a español
                $monthNameSpanish = date('F');
                $monthNameSpanish = [
                    'January' => 'enero',
                    'February' => 'febrero',
                    'March' => 'marzo',
                    'April' => 'abril',
                    'May' => 'mayo',
                    'June' => 'junio',
                    'July' => 'julio',
                    'August' => 'agosto',
                    'September' => 'septiembre',
                    'October' => 'octubre',
                    'November' => 'noviembre',
                    'December' => 'diciembre',
                ][$monthNameSpanish];
                echo ucfirst($monthNameSpanish);
            @endphp
            de {{ date('Y') }}
        </p>
        <p></p>
        <p></p>

        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-break" align="center" style="margin-top:-5; margin-bottom:-5;">
            {{ $coordinador }}




        <p class="text-break" class="font-weight-bold" align="center"
            style="margin-top:-5; margin-bottom:-5;font-size: 11pt;">
            COORDINADOR DEL CENTRO DE IDIOMAS</p>
        <p class="text-break" class="font-weight-bold" align="center"
            style="margin-top:-5; margin-bottom:-5;font-size: 11pt;"> UNIDAD
            ACADEMICA {{ strtoupper($UnidadAcademica['Alias']) }}</p>
        <p></p>
        <p></p>
        <p></p>
        <p></p>
        <p class="text-justify" style="font-size: 9pt;">Nota.- El presente certificado es de uso interno y exclusivo
            de la Escuela Militar de Ingenieria, mismo que tiene una vigencia de dos años
            a
            partir de la fecha de emisión</p>

    </div>
    <img src="images/atras.png" class="watermark-center" alt="Marca de agua">
</body>

</html>
