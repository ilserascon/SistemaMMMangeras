<table>
    <thead>
        <tr>
            <th>Folio</th>
            <th>Proveedor</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Motivo de cancelación</th>
        </tr>
    </thead>
    <tbody>
        @foreach($facturas as $factura)
        <tr>
            <td>{{ $factura->folio }}</td>
            <td>{{ $factura->proveedor }}</td>
            <td>{{ $factura->fecha }}</td>
            <td>{{ number_format($factura->total, 2) }}</td>
            <td>{{ optional($factura->user)->name }}</td>
            <td>{{ $factura->cancelado ? 'Cancelada' : 'Activa' }}</td>
            <td>{{ $factura->motivo_cancelacion }}</td>
        </tr>
        @endforeach
    </tbody>
</table>