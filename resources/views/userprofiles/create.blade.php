<x-layout>

    <x-slot:name>Añadir un usuario a la tabla</x-slot:name>

    <h1 class="mb-3">Añadir un usuario a la tabla</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form action="{{ route('userprofiles.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name" class="form-control @error('name')
            is-invalid  @enderror" @error('name') aria-invalid="true"
            aria-errormessage="error-name" @enderror value="{{ old('name') }}">

            @error('name')
                <div id="error-name" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Categoria</label>
            <input type="category" id="category" name="category" class="form-control"
                value="{{ old('category') }}">
            @error('category')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <fieldset class="mb-3" >
            <legend>Géneros (femenino o masculino)</legend>
            @foreach ($genders as $gender)
                <label class="me-3">
                    <input type="radio" name="gender_id[]" value="{{ $gender->gender_id }}"
                    @checked(in_array($gender->gender_id, old('gender_id',[])))>
                    {{ $gender->name }}
                </label>
            @endforeach
        </fieldset>

        <div class="mb-3">
            <label for="age" class="form-label">Edad</label>
            <input type="age" id="age" name="age" class="form-control"
                value="{{ old('age') }}">
            @error('age')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Texto</label>
            <textarea name="text" id="text" class="form-control">{{ old('text') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">
                Portada <span class="small">(Opcional)</span>
            </label>
            <input type="file" id="cover" name="cover" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Publicar</button>

    </form>

    <a href="{{ route('userprofiles.index') }}">Volver</a>

</x-layout>
