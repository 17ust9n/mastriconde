<x-layout>

    <h1>Tu carrito de compras</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($shopcart) > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($shopcart as $id => $item)
                    @php $subtotal = $item['precio'] * $item['cantidad']; @endphp
                    <tr>
                        <td>
                            <strong>{{ $item['nombre'] }}</strong><br>
                            @if($item['imagen'])
                                <img src="{{ asset('storage/' . $item['imagen']) }}" alt="{{ $item['nombre'] }}" style="max-width: 100px;">
                            @endif
                        </td>
                        <td>{{ $item['cantidad'] }}</td>
                        <td>${{ number_format($item['precio'], 2) }}</td>
                        <td>${{ number_format($subtotal, 2) }}</td>
                        <td>


                        {{-- Botón para disminuir una unidad --}}
                        <form action="{{ route('shopcart.disminuir', $id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm">−</button>
                        </form>

                        {{-- Botón para aumentar una unidad --}}
                        <form action="{{ route('shopcart.aumentar', $id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">+</button>
                        </form>

                        {{-- Botón para eliminar el producto por completo --}}
                        <form action="{{ route('shopcart.quitar', $id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                        </form>

                        </td>

                    </tr>
                    @php $total += $subtotal; @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th>${{ number_format($total, 2) }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <form action="{{ route('shopcart.vaciar') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
        </form>
    @else
        <p>Tu carrito está vacío.</p>
    @endif

    <p><a href="{{ route('shoes.index') }}" class="btn btn-primary mt-3">Seguir comprando</a></p>

</x-layout>