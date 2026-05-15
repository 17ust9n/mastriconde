<x-layout>

    <x-slot:title>Detalle del Usuario {{ $userprofile->name }}</x-slot:title>

    <h1 class="mb-3">{{ $userprofile->name }}</h1>


    <div class="col-3">
    @php
        $genderImage = $userprofile->gender_fk == 1
            ? asset('images/mujer.jpg')
            : asset('images/hombre.png');
    @endphp

    <img src="{{ $genderImage }}" alt="Foto según género" class="img-thumbnail" width="150">
    </div>

    <dl class="mb-3">
        <dt>Edad: <dd>{{ $userprofile->age }}</dd></dt>
    </dl>

    <dl class="mb-3">
        <dt>Categoria: <dd>{{ $userprofile->category }}</dd></dt>
    </dl>

    <dl class="mb-3">
        <dt>Género:</dt>
        <dd>{{ $userprofile->gender_fk == 1 ? 'Femenino' : 'Masculino' }}</dd>
    </dl>

    <hr class="mb-3">

    <h2>Texto</h2>
    <div>{{ $userprofile->text }}</div>

    <a href="{{ route('userprofiles.index') }}">Volver</a>

</x-layout>