<x-layout>

    <x-slot:name>Editar información del usuario {{ $userprofile->name }}</x-slot:name>

    <h1 class="mb-3">Editar {{ $userprofile->name }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            La información ingresada contiene errores. Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form action="{{ route('userprofiles.update', ['id' => $userprofile->user_id]) }}"
          method="post">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   @error('name') aria-invalid="true" aria-errormessage="error-name" @enderror
                   value="{{ old('name', $userprofile->name) }}">
            @error('name')
                <div id="error-name" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Categoría</label>
            <input type="text" id="category" name="category"
                   class="form-control @error('category') is-invalid @enderror"
                   @error('category') aria-invalid="true" aria-errormessage="error-category" @enderror
                   value="{{ old('category', $userprofile->category) }}">
            @error('category')
                <div id="error-category" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <fieldset class="mb-3">
            <legend>Género</legend>
            @foreach ($genders as $gender)
                <label class="me-3">
                    <input type="radio" name="gender_id" value="{{ $gender->gender_id }}"
                        @checked(old('gender_id', $userprofile->gender_id) == $gender->gender_id)>
                    {{ $gender->name }}
                </label>
            @endforeach
        </fieldset>

        <div class="mb-3">
            <label for="age" class="form-label">Edad</label>
            <input type="number" id="age" name="age"
                   class="form-control @error('age') is-invalid @enderror"
                   @error('age') aria-invalid="true" aria-errormessage="error-age" @enderror
                   value="{{ old('age', $userprofile->age) }}">
            @error('age')
                <div id="error-age" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Texto</label>
            <textarea name="text" id="text" class="form-control">
            {{ old('text', $userprofile->text) }}</textarea>
        </div>

        <div class="mb-3">
            <p>Portada actual</p>
            @if ($userprofile->cover)
                <img class="img-fluid"
                     src="{{ \Illuminate\Support\Facades\Storage::url($userprofile->cover) }}"
                     alt="{{ $userprofile->cover_description }}" style="max-width: 300px">
            @else
                <p>Sin portada</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="cover_description" class="form-label">
                Portada <span class="small">(Opcional)</span>
            </label>
            <input type="text" id="cover_description" name="cover_description"
            class="form-control" value="{{ old('cover_description',
            $userprofile->cover_description) }}">
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>

    <a href="{{ route('userprofiles.index') }}">Volver</a>

</x-layout>