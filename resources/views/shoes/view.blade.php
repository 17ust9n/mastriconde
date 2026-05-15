<x-layout>

    <x-slot:title>Detalle del Producto {{ $shoe->title }}</x-slot:title>

    <h1 class="mb-3">{{ $shoe->title }}</h1>


    <div class="d-flex gap-3 align-items-start">
        <div class="col-3">
    @php
        $imageMap = [
            'Louis Vuitton Marrón' => 'zapatillaHombre1.webp',
            'Zapatos H Azul' => 'zapatillasNenes1.webp',
            'Saint Laurent París' => 'zapatosMujer3.webp',
            'Paris Sweet' => 'zapatosMujer.jpg',
            'H Shoe' => 'zapatillasNenes.webp',
            'H Mujer' => 'zapatillasNenes3.webp',
        ];

        $customImage = $imageMap[$shoe->title] ?? null;
    @endphp

    @if ($customImage)
        <img class="img-fluid"
             src="{{ asset('images/' . $customImage) }}"
             alt="Imagen para {{ $shoe->title }}">
    @elseif ($shoe->cover)
        <img class="img-fluid"
             src="{{ \Illuminate\Support\Facades\Storage::url($shoe->cover) }}"
             alt="{{ $shoe->cover_description }}">
    @else
        <p>Sin imagen</p>
    @endif
    </div>
    </div>

    <dl class="mb-3">
        <dt>Precio</dt>
        <dd>${{ $shoe->price }}</dd>
    </dl>

    <dl class="mb-3">
        <dt>Edad:</dt>
        <dd>
        @if ($shoe->rating_fk == 1)
            Bebés
        @elseif ($shoe->rating_fk == 2)
            Niños de 5 años
        @elseif ($shoe->rating_fk == 3)
            Niños de 10 años
        @elseif ($shoe->rating_fk == 4)
            Adolescente
        @elseif ($shoe->rating_fk == 5)
            Adulto
        @else
            Desconocido
        @endif
        </dd>
    </dl>

    <dl class="mb-3">
        <dt>Género:</dt>
        <dd>{{ $shoe->gender_fk == 1 ? 'Femenino' : 'Masculino' }}</dd>
    </dl>

    <hr class="mb-3">

    <h2>Texto</h2>
    <div>{{ $shoe->text }}</div>

    <a href="{{ route('shoes.index') }}">Volver</a>

</x-layout>
