<h1>Lista de Pacientes</h1>

<table border="1">
    <thead>
        <tr>
            <th>Apodo</th>
            <th>Edad</th>
            <th>Peso</th>
            <th>Ultimo Chequeo</th>
        </tr>
    </thead>
    <tbody>
       
        @forelse($pacientes as $p)
            <tr>
                <td>{{ $p->Apodo }}</td>
                <td>{{ $p->Edad }}</td>
                <td>{{ $p->Peso }}</td>
                <td>{{ $p->UltimaCita }}</td>
            </tr>
        @empty
           
            <tr>
                <td colspan="4">No se encontraron registros en el sistema.</td>
            </tr>
        @endforelse
    </tbody>
</table>