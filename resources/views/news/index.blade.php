<x-layout>

    <h1>Novedades</h1>
    
    @auth
        <p><a href="{{ route('news.create') }}">Publicar una Noticia</a></p>
    @endauth
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Fecha de Publicación</th>
                
                @auth
                <th>Acciones</th>
                @endauth
                
            </tr>
            @foreach ($news as $new)
            <tr>
                <td>{{ $new->new_id }}</td>
                <td>{{ $new->title }}</td>
                <td>{{ $new->publicate_date }}</td>
                <td class="align-top">
                    <div class="d-flex gap-2">
                        <a href="{{ route('news.view', [ 'id' => $new->new_id ]) }}"
                        class="btn btn-primary">Ver</a>

                        @auth
                            <a href="{{ route('news.edit', [ 'id' => $new->new_id ]) }}"
                            class="btn btn-secondary">Editar</a>

                            <a href="{{ route('news.delete', [ 'id' => $new->new_id ]) }}"
                            class="btn btn-danger">Eliminar</a>

                        @endauth

                    </div>
                </td>
            </tr>
            @endforeach
        </thead>

    </table>

</x-layout>
