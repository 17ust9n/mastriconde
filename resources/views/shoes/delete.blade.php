<x-layout>

    <x-slot:title>Detalle del producto {{ $shoe->title }}</x-slot:title>

    <h1 class="mb-3">confirmación para eliminar {{ $shoe->title }}</h1>
    <p class="mb-3">Estás a punto de <b>Eliminar</b> el producto <b>{{ $shoe->title }}</b>.</p>
    <p>¿Querés proceder con la eliminación?</p>

    <form action="{{ route('shoes.destroy', ['id' => $shoe->shoe_id]) }}" method="post"
    class="mb-3">
        
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Si, eliminar {{ $shoe->title }} </button>

    </form>

    {{-- TODO: agregar la imagen para la portada --}}
    <dl class="mb-3">
        <dt>Precio</dt>
        <dd>${{ $shoe->price }}</dd>
    </dl>

    <a href="{{ route('shoes.index') }}">Volver</a>

</x-layout>
