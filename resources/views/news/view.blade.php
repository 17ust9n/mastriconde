<x-layout>

    <x-slot:title>Detalle de la Noticia {{ $new->title }}</x-slot:title>

    <h1 class="mb-3">{{ $new->title }}</h1>

    <div class="d-flex gap-3 align-items-start">
        <div class="col-3">
    @php
        $imageMap = [
            'Llega al mercado una nueva colección para el invierno' => 'PEGASUS GTX.jpg',
            'Botas de Walmart que parecen de Ugg' => 'WALMART.jpg',
            'Qué objeto de cocina se puede usar para lustrar los zapatos?' => 'betun-zapatos-piel-limpiar.webp',
        ];

        $customImage = $imageMap[$new->title] ?? null;
    @endphp

    @if ($customImage)
        <img class="img-fluid"
             src="{{ asset('images/' . $customImage) }}"
             alt="Imagen para {{ $new->title }}">
    @elseif ($new->cover)
        <img class="img-fluid"
             src="{{ \Illuminate\Support\Facades\Storage::url($new->cover) }}"
             alt="{{ $new->cover_description }}">
    @else
        <p>Sin imagen</p>
    @endif
    </div>
    </div>

    <dl class="mb-3">
        <dt>Fecha de Publicación</dt>
        <dd>{{ $new->publicate_date }}</dd>
    </dl>

    <hr class="mb-3">

    <h2>Texto</h2>
    <div>{{ $new->text }}</div>

    <a href="{{ route('news.index') }}">Volver</a>

</x-layout>