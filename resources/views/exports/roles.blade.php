<table>
    <thead>
        <tr>
            <th colspan="3" style="text-align: center;">Carreras</th>
        </tr>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($roles as $rol)
            <tr>
                <td>{{ $rol->id }}</td>
                <td>{{ $rol->Rol }}</td>
                <td>{{ $rol->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
