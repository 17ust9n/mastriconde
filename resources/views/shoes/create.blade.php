<x-layout>

    <x-slot:title>Publicar un producto</x-slot:title>

    <h1 class="mb-3">Publicar un producto</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form action="{{ route('shoes.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" id="title" name="title" class="form-control @error('title')
            is-invalid  @enderror" @error('title') aria-invalid="true"
            aria-errormessage="error-title" @enderror value="{{ old('title') }}">
            
            @error('title')
                <div id="error-title" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Precio ($)</label>
            <input type="date" id="price" name="price" class="form-control"
                value="{{ old('price') }}">
            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <fieldset class="mb-3" >
            <legend>Géneros (femenino o masculino)</legend>
            @foreach ($genders as $gender)
                <label class="me-3">
                    <input type="ratio" name="gender_id[]" value="{{ $gender->gender_id }}"
                    @checked(in_array($gender->gender_id, old('gender_id',[])))>
                    {{ $gender->name }}
                </label>
            @endforeach
        </fieldset>

        <div class="mb-3">
            <label for="rating_fk" class="form-label">Edad</label>
            <select name="rating_fk" id="rating_fk" class="form-control">
            @foreach ($ratings as $rating)
                <option value="{{ $rating->rating_id }}"
                    @selected( $rating->rating_id == old('rating_fk') )>
                    {{ $rating->name }} - ({{ $rating->abbreviation }})
                </option>
            @endforeach

            </select>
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

    <a href="{{ route('shoes.index') }}">Volver</a>

</x-layout>
