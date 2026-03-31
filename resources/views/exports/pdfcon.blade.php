<!DOCTYPE html>
<html>

<head>
    <title>Certificado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
            font-size: 0.9em;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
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
    <img src="images/titu.png" class="watermark-center" alt="Marca de agua">
    <table>
        <thead>
            <tr>
                <th colspan="5">ESTUDIANTES CERTIFICADOS IDIOMAS</th>
            </tr>
            <tr>
                <th>PATERNO</th>
                <th>MATERNO</th>
                <th>NOMBRE</th>

                <th>CI</th>
                <th>CARRERA</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $alumno)
                <tr>
                    <td>{{ $alumno->paterno }}</td>
                    <td>{{ $alumno->materno }}</td>
                    <td>{{ $alumno->nombre }}</td>
                    <td>{{ $alumno->ci }}</td>
                    <td>{{ $alumno->carrera->Carrera }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
