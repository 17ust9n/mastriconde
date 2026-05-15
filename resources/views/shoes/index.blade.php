<x-layout>

    <h1>Nuestro calzado</h1>

    @auth
        <p><a href="{{ route('shoes.create') }}">Añadir un Producto</a></p>
    @endauth
    <section class="mb-3">
        <h2>Buscador</h2>
        <form action="{{ route('shoes.index') }}" method="get">
            <div class="d-flex gap-3 align-items-end mb-3">
                <div>
                    <label for="s-title" class="form-label">Titulo</label>
                    <input type="search" id="s-title" name="s-title" class="form-control"
                    value ="{{ $searchParams['s-title'] }}">
                </div>
                <div>
                    <label for="s-rating" class="form-label">Edad</label>
                    <select name="s-rating" id="s-rating" class="form-control">
                    <option value="">Todas</option>
                    @foreach ($ratings as $rating)
                        <option value="{{ $rating->rating_id }}"
                            @selected($rating->rating_id == $searchParams['s-rating'])>
                            {{ $rating->name }}
                        </option>
                    @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" >Buscar</button>
            </div>
        </form>
    </section>
    @if (!empty($searchParams['s-title']))
        <p class="mb-3 fst-italic" >
            mostrando los resultados de la busqueda para el termino:
            <b>{{ $searchParams['s-title'] }}</b>
        </p>
    @endif
    @if ($shoes->isNotEmpty())
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Precio ($)</th>
                <th>Género</th>
                <th>Edad</th>

                @auth
                <th>Acciones</th>
                @else
                <th>Cantidad</th>
                @endauth

            </tr>
            @foreach ($shoes as $shoe)
            <tr>
                <td class="align-top">{{ $shoe->shoe_id }}</td>
                <td class="align-top">{{ $shoe->title }}</td>
                <td class="align-top">{{ $shoe->price }}</td>

                <td class="align-top">
                <span class="badge bg-secondary">{{ $shoe->gender->name }}</span>
                </td>

                <td class="align-top">{{ $shoe->rating->name }}</td>
                <td class="align-top">
                    <div class="d-flex gap-2">
                        <a href="{{ route('shoes.view', [ 'id' => $shoe->shoe_id ]) }}"
                        class="btn btn-primary">Ver</a>

                        @auth
                            <a href="{{ route('shoes.edit', [ 'id' => $shoe->shoe_id ]) }}"
                            class="btn btn-secondary">Editar</a>

                            <a href="{{ route('shoes.delete', [ 'id' => $shoe->shoe_id ]) }}"
                            class="btn btn-danger">Eliminar</a>
                        
                        @else
                            <form action="{{ route('shopcart.agregar', $shoe->shoe_id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Agregar al Carrito de compras</button>
                            </form>

                        @endauth

                    </div>

                </td>

                @auth
                @else
                <td>
                    {{ $shopcart[$shoe->shoe_id]['cantidad'] ?? 0 }} {{-- 👈 MUESTRA LA CANTIDAD --}}
                </td>
                @endauth
                
            </tr>
            @endforeach
        </thead>

        </table>
    @else
        <p>No se encontraron resultados con los criterios de busqueda ingresados</p>
    @endif
</x-layout>
