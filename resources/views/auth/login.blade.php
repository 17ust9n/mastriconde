<x-layout>
    <x-slot:title> iniciar Sesion </x-slot:title>

    <h1 class="mb-3">Iniciar a tu Cuenta</h1>

    <form action="{{ route('auth.authenticate') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Ingresar</button>

    </form>

    <div class="mt-3">
        <p>¿No tienes una cuenta? <a href="{{ route('auth.register.form') }}">Regístrate aquí</a></p>
    </div>

</x-layout>
