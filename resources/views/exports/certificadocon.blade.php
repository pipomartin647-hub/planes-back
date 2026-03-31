<!DOCTYPE html>
<html>

<head>
    <title>Certificado</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <th colspan="5" style="text-align: center;">ESTUDIANTES CERTIFICADOS IDIOMAS</th>
            </tr>
            <tr>
                <th style="text-align: center;">PATERNO</th>
                <th style="text-align: center;">MATERNO</th>
                <th style="text-align: center;">NOMBRE</th>

                <th style="text-align: center;">CI</th>
                <th style="text-align: center;">CARRERA</th>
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
