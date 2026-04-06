<table>
    <thead>
        <tr>
            <th>Bodega</th>
            <th>Código</th>
            <th>Producto</th>
            <th>Unidad</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach($inventarios as $inv)
        <tr>
            <td>{{ $inv->bodega->nombre }}</td>
            <td>{{ $inv->producto->codigo }}</td>
            <td>{{ $inv->producto->descripcion }}</td>
            <td>{{ $inv->producto->unidad }}</td>
            <td>{{ $inv->cantidad }}</td>
            <td>{{ $inv->producto->precio }}</td>
            <td>
                {{ $inv->cantidad * $inv->producto->precio }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>