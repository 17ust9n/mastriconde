<x-layout>
    <x-slot:title> Confirmacion de Edad Necesaria </x-slot:title>

    <h1 class="mb-3" >Se necesita la confirmacion de edad para continuar</h1>

    <p>La pelicula <b>{{ $movie->title }}</b> esta marcada como <b>Solo para mayores de 18 anios</b>.</p>
    <p>Para continuar, es necesario que cumplis con este requerimiento</p>

    <form action="{{ route('shoes.age-verification.save', ['id' => $shoe->shoe_id]) }}" method="post">
        @csrf
        <div class="d-flex gap-4">
            <button type="submit" class="btn btn-primary"> Si, soy mayor de edad </button>
            <a href="{{ route('shoes.index') }}" class="btn btn-danger">No, soy menor. Saquenme de Aqui!!!!</a>
        </div>
    </form>

</x-layout>
