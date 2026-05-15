<x-layout>

    <h1>Lista de empleados</h1>

    @auth
        <p><a href="{{ route('userprofiles.create') }}">Añadir un empleado o cliente</a></p>
    @endauth
    <section class="mb-3">
        <h2>Buscador</h2>
        <form action="{{ route('userprofiles.index') }}" method="get">
            <div class="d-flex gap-3 align-items-end mb-3">
                <div>
                    <label for="s-name" class="form-label">Nombre</label>
                    <input type="search" id="s-name" name="s-name" class="form-control"
                    value="{{ $searchParams['s-name'] ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary" >Buscar</button>
            </div>
        </form>
    </section>
    @if (!empty($searchParams['s-name'] ?? null))
        <p class="mb-3 fst-italic" >
            mostrando los resultados de la busqueda para el termino:
            <b>{{ $searchParams['s-name'] }}</b>
        </p>
    @endif
    @if ($userprofiles->isNotEmpty())
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoria</th>
                <th>Género</th>
                <th>Edad</th>

                @auth
                <th>Acciones</th>
                @endauth

            </tr>
            @foreach ($userprofiles as $userprofile)
            <tr>
                <td class="align-top">{{ $userprofile->user_id }}</td>
                <td class="align-top">{{ $userprofile->name }}</td>
                <td class="align-top">{{ $userprofile->category }}</td>

                <td class="align-top">
                <span class="badge bg-secondary">{{ $userprofile->gender?->name ?? 'Sin género' }}</span>
                </td>

                <td class="align-top">{{ $userprofile->age }}</td>

                <td class="align-top">
                    <div class="d-flex gap-2">
                        <a href="{{ route('userprofiles.view', [ 'id' => $userprofile-> user_id ]) }}"
                        class="btn btn-primary">Ver</a>

                        <a href="{{ route('userprofiles.edit', [ 'id' => $userprofile-> user_id ]) }}"
                        class="btn btn-secondary">Editar</a>
                        
                        <a href="{{ route('userprofiles.delete', [ 'id' => $userprofile-> user_id ]) }}"
                        class="btn btn-danger">Eliminar</a>

                    </div>
                </td>
            </tr>
            @endforeach
        </thead>

        </table>
        <a href="{{ route('user') }}">Ver Usuarios Registrados</a>
    @else
        <p>No se encontraron resultados con los criterios de busqueda ingresados</p>
    @endif
</x-layout>
