<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Plan de Implementación</title>
    <style>
        /* --- ESTILOS GENERALES Y DE PÁGINA --- */
        @page {
            /* Márgenes de la página */
            margin: 3.5cm 1.5cm 2.5cm 1.5cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }

        /* --- ENCABEZADO FIJO --- */
        .header {
            position: fixed;
            top: -2.8cm;
            /* Ajusta para subir el header al área del margen superior */
            left: 0cm;
            right: 0cm;
            height: 3cm;
            text-align: center;
        }

        .header .logo {
            width: 180px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header .codigo {
            position: absolute;
            top: 0;
            right: 0;
            font-size: 9pt;
            text-align: right;
        }

        .header .titulo {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 0.3cm 0;
            font-weight: bold;
            font-size: 11pt;
            /* Usamos margin-top para separar el título del logo */
            margin-top: 1.5cm;
        }



        /* --- CONTENIDO PRINCIPAL --- */
        .content {
            text-align: justify;
            line-height: 1.5em;
        }

        h4 {
            margin-top: 30px;
            margin-bottom: 15px;
        }

        /* --- ESTILOS DE TABLA MEJORADOS --- */
        .tabla {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-top: 15px;
        }

        .tabla th,
        .tabla td {
            border: 1px solid black;
            padding: 6px 8px;
            text-align: left;
        }

        .tabla thead th {
            background-color: #f0f0f0;
            text-align: center;
        }

        /* Agrega esto a tus estilos (<style>) */
        .tabla tbody tr {
            page-break-inside: avoid;
        }

        /* Regla clave para evitar que las filas o grupos de filas se corten */
        tr,
        td,
        th,
        tbody {
            page-break-inside: avoid !important;
        }

        /* --- OTROS --- */
        .preliminar-watermark {
            position: fixed;
            top: 40%;
            left: 5%;
            transform: rotate(-45deg);
            font-size: 6em;
            color: red;
            opacity: 0.1;
            z-index: -1000;
        }
    </style>
</head>

<body>
    <div class="preliminar-watermark">PRELIMINAR</div>
    <header class="header">
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <!-- Logo a la izquierda -->
                <td style="width: 25%; vertical-align: top;">
                    <img src="{{ public_path('images/logopislea.PNG') }}" alt="Logo" style="height: 50px;">
                </td>

                <!-- Texto + QR en una tabla horizontal -->
                <td style="width: 75%; text-align: right; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <!-- Texto informativo a la izquierda -->
                            <td style="text-align: right; font-size: 10px; padding-right: 10px;">
                                Versión de documento: 1<br>
                                Este documento fue creado para la presentación del Plan Institucional PISLEA<br>
                                compruebe la autenticidad escaneando el código QR
                            </td>
                            <!-- QR a la derecha del texto -->
                            <td style="text-align: right; width: 70px;">
                                <img src="{{ public_path('images/qr_p.png') }}" alt="QR" style="height: 60px;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Línea + Título centrado -->
        <table width="100%" style="border-top: 1px solid black; border-bottom: 1px solid black; margin-top: 5px;">
            <tr>
                <td style="text-align: center; font-weight: bold; font-size: 14px; padding: 6px 0;">
                    PLAN DE IMPLEMENTACIÓN DE SOFTWARE LIBRE Y ESTÁNDARES ABIERTOS
                </td>
            </tr>
        </table>
    </header>







    <footer class="footer">
        <span class="page-number"></span>
    </footer>


    <main class="content">

        <div>
            <h4>1. EQUIPO DE IMPLEMENTACIÓN</h4>
            <p>
                El equipo humano responsable de la implementación del Plan de Software Libre y Estándares Abiertos está
                conformado por profesionales designados para la elaboración, supervisión, soporte y seguimiento del
                plan. A
                continuación, se detalla la distribución del equipo:
            </p>
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nro</th>
                        <th>Datos del responsable</th>
                        <th>Unidad Asociada</th>
                        <th>Funciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fases[1]['datos'] ?? [] as $i => $persona)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ strtoupper($persona['datos_responsable'] ?? '') }}</td>
                            <td>{{ strtoupper($persona['unidadAsociada'] ?? $unidadAsociada) }}</td>
                            <td>{{ strtoupper($persona['funciones'] ?? '') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $datosFase2 = $fases[2]['datos'] ?? [];
            $mostrarTotales = count($datosFase2) > 1;

            $totalCantidad = 0;
            $totalNinguno = 0;
            $totalBasico = 0;
            $totalMedio = 0;
            $totalAlto = 0;

            foreach ($datosFase2 as $item) {
                $totalCantidad += (int) $item['cantidad'];
                $totalNinguno += (int) $item['nivel_ninguno'];
                $totalBasico += (int) $item['nivel_basico'];
                $totalMedio += (int) $item['nivel_medio'];
                $totalAlto += (int) $item['nivel_alto'];
            }
        @endphp

        <div style="page-break-before: always;">
            <h4>2. CANTIDAD DE PERSONAL POR UNIDAD VS CONOCIMIENTO DE SOFTWARE LIBRE</h4>
            <p>
                La siguiente tabla muestra la cantidad de personal por unidad organizativa según su nivel de
                conocimiento en
                Software Libre y Estándares Abiertos.
            </p>
            <table class="tabla">
                <thead>
                    <tr>
                        <th rowspan="2">Nro</th>
                        <th rowspan="2">Unidad asociada</th>
                        <th rowspan="2">Cantidad de personal</th>
                        <th colspan="4">Conocimiento de Software libre y estándares abiertos</th>
                    </tr>
                    <tr>
                        <th>Ninguno</th>
                        <th>Básico</th>
                        <th>Medio</th>
                        <th>Alto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datosFase2 as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ strtoupper($item['unidadAsociada'] ?? $unidadAsociada) }}</td>
                            <td>{{ $item['cantidad'] }}</td>
                            <td>{{ $item['nivel_ninguno'] }}</td>
                            <td>{{ $item['nivel_basico'] }}</td>
                            <td>{{ $item['nivel_medio'] }}</td>
                            <td>{{ $item['nivel_alto'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    @endforelse

                    @if ($mostrarTotales)
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="2" style="text-align: right;">TOTAL</td>
                            <td>{{ $totalCantidad }}</td>
                            <td>{{ $totalNinguno }}</td>
                            <td>{{ $totalBasico }}</td>
                            <td>{{ $totalMedio }}</td>
                            <td>{{ $totalAlto }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>


        @php
            $anioActual = now()->year;
            $anios = range($anioActual, $anioActual + 3);
            $datosGeneral = collect($fases[3]['datos'] ?? [])
                ->where('tipo_personal', 'General')
                ->values();

            $mostrarTotales = $datosGeneral->count() > 1;
            $sumaTotalPersonal = $datosGeneral->sum(function ($item) {
                return (int) $item['total_personal'];
            });
        @endphp

        <div style="page-break-before: always;">
            <h4>3. PERSONAL QUE REQUIERE CAPACITACIÓN/SENSIBILIZACIÓN</h4>
            <strong>A. PERSONAL DE OTRAS UNIDADES ORGANIZACIONALES</strong>
            <p>
                El cuadro a continuación identifica las unidades organizativas, su personal total y el número de
                personas que requieren capacitación en software libre, junto con un cronograma anual.
            </p>
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nro</th>
                        <th>Unidad asociada</th>
                        <th>Total Personal</th>
                        <th>Personal a capacitar</th>
                        <th>Gestión</th>
                        <th>Cronograma</th>
                    </tr>
                </thead>

                @forelse ($datosGeneral as $i => $item)
                    <tbody>
                        @foreach ($anios as $index => $anio)
                            <tr>
                                @if ($index === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ strtoupper($item['unidadAsociada'] ?? $unidadAsociada) }}</td>
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $item['total_personal'] }}</td>
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $item['personal_capacitacion'] }}</td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="6" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    </tbody>
                @endforelse

                @if ($mostrarTotales)
                    <tfoot>
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="2" style="text-align: right;">TOTAL</td>
                            <td style="text-align: center;">{{ $sumaTotalPersonal }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @php
            $datosSistemas = collect($fases[3]['datos'] ?? [])
                ->where('tipo_personal', 'Sistemas')
                ->values();

            $mostrarTotales = $datosSistemas->count() > 1;
            $sumaTotalPersonal = $datosSistemas->sum(function ($item) {
                return (int) $item['total_personal'];
            });
        @endphp

        <div style="page-break-before: always;">
            <h4>B. PERSONAL EN LA UNIDAD DE SISTEMAS QUE REQUIERE CAPACITACIÓN</h4>
            <p>
                El siguiente cuadro describe el personal en la unidad de sistemas que requiere formación específica en
                áreas clave. Se incluye un cronograma para garantizar el cumplimiento gradual.
            </p>
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nro</th>
                        <th>Temática</th>
                        <th>Total Personal</th>
                        <th>Personal a capacitar</th>
                        <th>Gestión</th>
                        <th>Cronograma</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($datosSistemas as $i => $item)
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="{{ count($anios) }}"
                                        style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}
                                    </td>
                                    <td rowspan="{{ count($anios) }}" style="vertical-align: middle;">
                                        {{ $item['tematica'] ?? '-' }}
                                    </td>
                                    <td rowspan="{{ count($anios) }}"
                                        style="text-align: center; vertical-align: middle;">
                                        {{ $item['total_personal'] }}
                                    </td>
                                    <td rowspan="{{ count($anios) }}"
                                        style="text-align: center; vertical-align: middle;">
                                        {{ $item['personal_capacitacion'] }}
                                    </td>
                                @endif

                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    @endforelse
                </tbody>

                @if ($mostrarTotales)
                    <tfoot>
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="2" style="text-align: right;">TOTAL</td>
                            <td style="text-align: center;">{{ $sumaTotalPersonal }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div style="page-break-before: always;">
            <h4>4. INVENTARIO DE SOFTWARE DE ESCRITORIO</h4>

            @php

                $datosFase5 = $fases[4]['datos'] ?? [];

                $totalEquipos = collect($datosFase5)->sum(fn($i) => intval($i['cantidad_equipos'] ?? 0));

            @endphp

            <p><strong>Cantidad total de equipos de computación de la entidad:</strong></p>
            <table class="tabla" style="width: 40%; margin-bottom: 10px;">
                <tr>
                    <td style="width: 70%; text-align: center;"><strong>Cantidad total de equipos de computación de la
                            entidad:</strong></td>
                    <td style="text-align: center;">{{ $totalEquipos }}</td>
                </tr>
            </table>

            <p>
                El inventario a continuación detalla la cantidad de <strong>equipos de escritorio y portátiles</strong>
                que serán migrados de <strong>software privativo</strong> a <strong>software libre</strong>.
                Incluye los sistemas operativos y suites ofimáticas actuales, así como las alternativas a ser adoptadas
                y un cronograma de avance anual.
            </p>

            @php
                $anioActual = now()->year;
                $anios = range($anioActual, $anioActual + 3);
            @endphp

            <table class="tabla">
                <thead>
                    <tr>
                        <th rowspan="2">Nro</th>
                        <th rowspan="2">Sistema operativo actual</th>
                        <th rowspan="2">Ofimática actual</th>
                        <th rowspan="2">Sistema operativo a migrar</th>
                        <th rowspan="2">Ofimática a migrar</th>
                        <th rowspan="2">Cantidad de equipos</th>
                        <th colspan="2">Cronograma de migración</th>
                    </tr>
                    <tr>
                        <th>Gestión</th>
                        <th>Cronograma de migración</th>
                    </tr>
                </thead>

                @forelse ($datosFase5 as $i => $item)
                    <tbody>
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">{{ $item['so_actual'] ?? '' }}
                                    </td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['ofimatica_actual'] ?? '' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">{{ $item['so_migrar'] ?? '' }}
                                    </td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['ofimatica_migrar'] ?? '' }}</td>
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $item['cantidad_equipos'] ?? 0 }}</td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="8" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    </tbody>
                @endforelse

                @if (count($datosFase5) > 0)
                    <tfoot>
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="5" style="text-align: right;">TOTAL</td>
                            <td style="text-align: center;">{{ $totalEquipos }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div style="page-break-before: always;">
            <h4>5. SERVIDORES</h4>
            <strong>A. SERVIDORES FÍSICOS</strong>

            @php
                $datosFase6 = $fases[5]['datos'] ?? []; // fase 6 real = index 5
                $anioActual = now()->year;
                $anios = range($anioActual, $anioActual + 3);
                $servidoresFisicos = collect($datosFase6)->where('tipo_servidor', 'Fisico')->values();
                $totalServidoresFisicos = $servidoresFisicos->sum(fn($i) => intval($i['cantidad_equipos'] ?? 0));
            @endphp

            <p><strong>Cantidad total de servidores físicos de la entidad:</strong></p>
            <table class="tabla" style="width: 40%; margin-bottom: 10px;">
                <tr>
                    <td style="width: 70%; text-align: center;"><strong>Cantidad total de servidores físicos de la
                            entidad:</strong></td>
                    <td style="text-align: center;">{{ $totalServidoresFisicos }}</td>
                </tr>
            </table>

            <p>
                La siguiente tabla enumera los servidores físicos que serán migrados de <strong>software
                    privativo</strong> a
                <strong>software libre</strong>, indicando el <strong>sistema operativo actual</strong>, la distribución
                <strong>Linux a implementar</strong>, la cantidad de servidores y un cronograma de migración.
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th rowspan="2">Nro</th>
                        <th rowspan="2">Sistema operativo base del hardware actual</th>
                        <th rowspan="2">Distribución a ser migrado</th>
                        <th rowspan="2">Cantidad de servidores</th>
                        <th colspan="2">Cronograma migración</th>
                    </tr>
                    <tr>
                        <th>Gestión</th>
                        <th>Cronograma migración</th>
                    </tr>
                </thead>

                @forelse ($servidoresFisicos as $i => $item)
                    <tbody>
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['so_general'] ?? '' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['distribucion_migrada'] ?? '' }}</td>
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $item['cantidad_equipos'] ?? 0 }}</td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="6" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    </tbody>
                @endforelse

                @if (count($servidoresFisicos) > 0)
                    <tfoot>
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="3" style="text-align: right;">TOTAL</td>
                            <td style="text-align: center;">{{ $totalServidoresFisicos }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div style="page-break-before: always;">
            <strong>B. SERVIDORES VIRTUALES</strong>

            @php
                $servidoresVirtuales = collect($fases[5]['datos'] ?? [])
                    ->where('tipo_servidor', 'Virtual')
                    ->values();
                $totalServidoresVirtuales = $servidoresVirtuales->sum(fn($i) => intval($i['cantidad_equipos'] ?? 0));
            @endphp

            <p><strong>Cantidad total de servidores virtuales de la entidad:</strong></p>
            <table class="tabla" style="width: 40%; margin-bottom: 10px;">
                <tr>
                    <td style="width: 70%; text-align: center;"><strong>Cantidad total de servidores virtuales de la
                            entidad:</strong></td>
                    <td style="text-align: center;">{{ $totalServidoresVirtuales }}</td>
                </tr>
            </table>

            <p>
                La tabla a continuación presenta los <strong>servidores virtuales</strong> que serán migrados a
                <strong>software libre</strong>, detallando el <strong>sistema operativo actual</strong>, la
                <strong>distribución Linux adoptada</strong>, la <strong>cantidad de servidores</strong> y un
                <strong>cronograma de migración</strong>.
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th rowspan="2">Nro</th>
                        <th rowspan="2">Sistema operativo del servidor virtual</th>
                        <th rowspan="2">Distribución a ser migrado</th>
                        <th rowspan="2">Cantidad de servidores</th>
                        <th colspan="2">Cronograma migración</th>
                    </tr>
                    <tr>
                        <th>Gestión</th>
                        <th>Cronograma migración</th>
                    </tr>
                </thead>

                @forelse ($servidoresVirtuales as $i => $item)
                    <tbody>
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['so_general'] ?? '' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['distribucion_migrada'] ?? '' }}</td>
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $item['cantidad_equipos'] ?? 0 }}</td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="6" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    </tbody>
                @endforelse

                @if (count($servidoresVirtuales) > 0)
                    <tfoot>
                        <tr style="font-weight: bold; background-color: #f9f9f9;">
                            <td colspan="3" style="text-align: right;">TOTAL</td>
                            <td style="text-align: center;">{{ $totalServidoresVirtuales }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        <div style="page-break-before: always;">
            <h4>6. SISTEMAS, APLICACIONES O SERVICIOS</h4>

            @php
                $datosFase7 = $fases[6]['datos'] ?? [];
                $totalSistemas = count($datosFase7);
            @endphp

            <p><strong>Cantidad total de sistemas, aplicaciones y servicios de la entidad:</strong></p>
            <table class="tabla" style="width: 40%; margin-bottom: 10px;">
                <tr>
                    <td style="width: 70%; text-align: center;"><strong>Cantidad total de sistemas, aplicaciones y
                            servicios de la entidad:</strong></td>
                    <td style="text-align: center;">{{ $totalSistemas }}</td>
                </tr>
            </table>

            <p>
                El inventario siguiente muestra los <strong>sistemas, aplicaciones y servicios</strong> de la entidad,
                junto con
                sus tecnologías actuales, la operación a realizar (<em>migración, desarrollo, etc.</em>) y un cronograma
                de
                avance.
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th rowspan="2">Nro</th>
                        <th rowspan="2">Nombre de Sistema, Aplicaciones o Servicios</th>
                        <th rowspan="2">Framework o Lenguaje de programación actual</th>
                        <th rowspan="2">Motor de base de datos actual</th>
                        <th rowspan="2">Operación a realizar</th>
                        <th colspan="2">Cronograma de avance</th>
                    </tr>
                    <tr>
                        <th>Gestión</th>
                        <th>Cronograma de avance</th>
                    </tr>
                </thead>

                @forelse ($datosFase7 as $i => $item)
                    <tbody>
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['sistema_aplicacion'] ?? '' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['lenguaje_actual'] ?? '' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">{{ $item['motor_bd'] ?? '' }}
                                    </td>
                                    <td rowspan="4" style="vertical-align: middle;">{{ $item['operacion'] ?? '' }}
                                    </td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? 0 }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="7" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    </tbody>
                @endforelse
            </table>
        </div>
        <div style="page-break-before: always;">
            <h4>7. INVENTARIO DE SOFTWARE ASOCIADO A UN HARDWARE ESPECIALIZADO</h4>

            @php
                $datosFase8 = $fases[7]['datos'] ?? [];
                $totalSoftware = count($datosFase8);
            @endphp

            <p>
                El siguiente cuadro detalla el inventario de <strong>software asociado a hardware especializado</strong>
                que será migrado o adaptado.
                Se incluye el nombre del software, el fabricante, el hardware al que está asociado y el uso previsto.
            </p>



            <table class="tabla">
                <thead>
                    <tr>
                        <th style="width: 5%;">Nro</th>
                        <th>Nombre del software</th>
                        <th>Fabricante</th>
                        <th>Hardware asociado</th>
                        <th>Uso del sistema</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datosFase8 as $i => $item)
                        <tr>
                            <td style="text-align: center;">{{ $i + 1 }}</td>
                            <td>{{ $item['nombre_software'] ?? '-' }}</td>
                            <td>{{ $item['fabricante'] ?? '-' }}</td>
                            <td>{{ $item['hardware'] ?? '-' }}</td>
                            <td>{{ $item['uso'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div style="page-break-before: always;">
            <h4>8. CONJUNTO DE DATOS</h4>

            @php
                $datosFase9 = $fases[8]['datos'] ?? [];
                $totalDatos = count($datosFase9);
                $anios = range(now()->year, now()->year + 3);
            @endphp

            <p>
                Los conjuntos de datos que se migrarán de <strong>formatos privativos</strong> a <strong>estándares
                    abiertos</strong>
                se presentan en la siguiente tabla, especificando las <strong>características principales</strong>, el
                <strong>formato actual</strong>, el <strong>formato a adoptar</strong> y un <strong>cronograma de
                    avance</strong>.
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th style="width: 5%;">Nro</th>
                        <th>Descripción/Características</th>
                        <th>Formato actual</th>
                        <th>Formato a ser adoptado</th>
                        <th>Gestión</th>
                        <th>Cronograma de adaptación por porcentaje de avance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datosFase9 as $i => $item)
                        @foreach ($anios as $j => $anio)
                            <tr>
                                @if ($j === 0)
                                    <td rowspan="4" style="text-align: center; vertical-align: middle;">
                                        {{ $i + 1 }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['descripcion'] ?? '-' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['formato_actual'] ?? '-' }}</td>
                                    <td rowspan="4" style="vertical-align: middle;">
                                        {{ $item['formato_adoptado'] ?? '-' }}</td>
                                @endif
                                <td style="text-align: center;">{{ $anio }}</td>
                                <td style="text-align: center;">{{ $item['a' . $anio] ?? '0' }}%</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;"><em>No hay datos disponibles.</em></td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
        <div style="page-break-before: always;">
            <h4>9. NORMATIVA DE APLICACIÓN A SOFTWARE ABIERTO</h4>

            @php
                $datosFase10 = $fases[9]['datos'] ?? [];
                $totalNormas = count($datosFase10);
            @endphp

            <p>
                Las normativas internas que respaldan la migración al <strong>software libre</strong> y a
                <strong>estándares abiertos</strong> son listadas a continuación, incluyendo su fecha de emisión y una
                breve descripción.
            </p>

            <table class="tabla">
                <thead>
                    <tr>
                        <th style="width: 5%;">Nro</th>
                        <th>Nombre de la normativa</th>
                        <th>Descripción</th>
                        <th style="width: 20%;">Fecha de creación</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($datosFase10 as $i => $item)
                        <tr>
                            <td style="text-align: center;">{{ $i + 1 }}</td>
                            <td>{{ $item['norma'] ?? '-' }}</td>
                            <td>{{ $item['descripcion'] ?? '-' }}</td>
                            <td style="text-align: center;">
                                {{ \Carbon\Carbon::parse($item['fecha_creacion'])->format('d/m/Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;"><em>No hay normativas registradas.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>


    </main>
</body>

</html>
