<x-layout>

    <x-slot:name>Detalle del usuario {{ $userprofile->name }}</x-slot:name>

    <h1 class="mb-3">confirmación para eliminar {{ $userprofile->name }}</h1>
    <p class="mb-3">Estás a punto de <b>Eliminar</b> al usuario <b>{{ $userprofile->name }}</b>.</p>
    <p>¿Querés proceder con la eliminación?</p>

    <form action="{{ route('userprofiles.destroy', ['id' => $userprofile->user_id]) }}" method="post"
    class="mb-3">

        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Si, eliminar {{ $userprofile->name }} </button>

    </form>

    {{-- TODO: agregar la imagen para la portada --}}

    <a href="{{ route('userprofiles.index') }}">Volver</a>

</x-layout>
