<x-layout>

    <x-slot:title>Editar producto {{ $shoe->title }}</x-slot:title>

    <h1 class="mb-3">Editar {{ $shoe->title }}</h1>
    @if ($errors->any())
        <div class="alert alert-danger"> La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form action="{{ route('shoes.update', ['id' => $shoe->shoe_id ]) }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" id="title" name="title" class="form-control @error('title')
            is-invalid  @enderror" @error('title') aria-invalid="true"
            aria-errormessage="error-title" @enderror value="{{ old('title', $shoe->title) }}">
            @error('title')
                <div id="error-title" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Precio</label>
            <input type="text" id="price" name="price"
                class="form-control @error('price') is-invalid  @enderror"
                @error('price') aria-invalid="true" aria-errormessage="error-price" @enderror
                value="{{ old('price', $shoe->price) }}">
            @error('price')
                <div id="error-price" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

    <fieldset class="mb-3">
        <legend>Géneros (femenino o masculino)</legend>
        @foreach ($genders as $gender)
            <label class="me-3">
                <input type="radio" name="gender_id" value="{{ $gender->gender_id }}"
                    @checked(old('gender_id', $shoe->gender_id) == $gender->gender_id)>
                {{ $gender->name }}
            </label>
        @endforeach
    </fieldset>

        <div class="mb-3">
            <label for="rating_fk" class="form-label">Clasificación</label>
            <select name="rating_fk" id="rating_fk" class="form-control">

            @foreach ($ratings as $rating)
                <option value="{{ $rating->rating_id }}"
                @selected($rating->rating_id == old('rating_fk', $shoe->rating_fk))>
               {{ $rating->name }} - ({{ $rating->abbreviation }})
                </option>
            @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Texto</label>
            <textarea name="text" id="text" class="form-control">{{ old('text', $shoe->text) }}</textarea>
        </div>

        <div class="mb-3">
            <p>portada actual</p>
            @if ($shoe->cover)
                <img class="img-fluid" src="{{ \Illuminate\Support\Facades\Storage::url($shoe->cover) }}"
                alt="{{ $shoe->cover_description }}" style="max-width: 300px">

            @else
                <p>Sin portada</p>
            @endif

        </div>

        <div class="mb-3">
            <label for="cover_description" class="form-label">Portada
            <span class="small">(Opcional)</span></label>
            <input type="text" id="cover_description" name="cover_description" class="form-control"
            value="{{ old('cover_description', $shoe->cover_description) }}">
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>

    </form>

    <a href="{{ route('shoes.index') }}">Volver</a>

</x-layout>