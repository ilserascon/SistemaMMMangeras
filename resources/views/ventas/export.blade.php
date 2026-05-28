<table>
    <thead>
        <tr>
            <th>Folio</th>
            <th>Cliente</th>
            <th>Bodega</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Observación</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->folio }}</td>
            <td>{{ optional($venta->cliente)->nombre }}</td>
            <td>{{ optional($venta->bodega)->nombre }}</td>
            <td>{{ number_format($venta->total, 2) }}</td>
            <td>{{ ucfirst($venta->estado) }}</td>
            <td>{{ $venta->fecha }}</td>
            <td>{{ $venta->observacion }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
