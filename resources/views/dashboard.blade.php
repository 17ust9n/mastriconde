<!-- resources/views/dashboard.blade.php -->
<x-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="container">
        <h1>Bienvenido al Dashboard</h1>

        <p>¡Hola, {{ Auth::user()->name }}! Estás viendo tu área privada.</p>

        <div class="mt-4">
            <h3>Información del Usuario</h3>
            <ul>
                <li><strong>Nombre:</strong> {{ Auth::user()->name }}</li>
                <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
            </ul>
        </div>

        <div class="mt-4">
            <a href="{{ route('auth.logout') }}" class="btn btn-danger">Cerrar sesión</a>
        </div>
    </div>
</x-layout>
