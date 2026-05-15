<x-layout>

    <x-slot:title>Detalle de la Noticia {{ $new->title }}</x-slot:title>

    <h1 class="mb-3">confirmación para eliminar {{ $new->title }}</h1>
    <p class="mb-3">Estás a punto de <b>Eliminar</b> la noticia <b>{{ $new->title }}</b>.</p>
    <p>¿Querés proceder con la eliminación?</p>

    <form
        action="{{ route('news.destroy', ['id' => $new->new_id]) }}" method="post"
        class="mb-3">
        
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Si, eliminar {{ $new->title }} </button>

    </form>

    {{-- TODO: agregar la imagen para la portada --}}
    <dl class="mb-3">
        <dt>Fecha de Publicación</dt>
        <dd>{{ $new->publicate_date }}</dd>
    </dl>

    <hr class="mb-3">

    <h2>Texto</h2>
    <div>{{ $new->text }}</div>

    <a href="{{ route('news.index') }}">Volver</a>

</x-layout>
