<x-layout>
    <x-slot:title>Usuarios Registrados</x-slot:title>

    <h1 class="mb-3">Lista de Usuarios Registrados</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('userprofiles.index') }}">Volver</a>

</x-layout>