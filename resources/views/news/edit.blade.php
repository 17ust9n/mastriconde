<x-layout>

    <x-slot:title>Editar la noticia {{ $new->title }}</x-slot:title>

    <h1 class="mb-3">Editar {{ $new->title }}</h1>
    @if ($errors->any())
        <div class="alert alert-danger"> La información ingresada contiene errores.
            Por favor, revisá los campos y probá de nuevo
        </div>
    @endif

    <form action="{{ route('news.update', ['id' => $new->new_id ]) }}" method="post">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" id="title" name="title" class="form-control @error('title')
            is-invalid  @enderror" @error('title') aria-invalid="true"
            aria-errormessage="error-title" @enderror value="{{ old('title', $new->title) }}">
            @error('title')
                <div id="error-title" class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="publicate_date" class="form-label">Fecha de Estreno</label>
            <input type="date" id="publicate_date" name="publicate_date" class="form-control"
            value="{{ old('publicate_date', $new->publicate_date) }}">
            
            @error('publicate_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Texto</label>
            <textarea name="text" id="text" class="form-control">{{ old('text', $new->text) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">
                Portada <span class="small">(Opcional)</span>
            </label>
            <input type="file" id="cover" name="cover" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Aplicar Cambios</button>

    </form>

    <a href="{{ route('news.index') }}">Volver</a>


</x-layout>