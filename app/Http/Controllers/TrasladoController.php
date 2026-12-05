<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Bodega;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TrasladoController extends Controller
{
    private const BODEGA_FACTURAS_ID = 1;

    public function index(Request $request)
    {
        $bodegasOrigen = Bodega::all();
        $bodegasDestino = Bodega::where('id', '!=', self::BODEGA_FACTURAS_ID)->get();

        $traslados = Movimiento::with(['bodegaOrigen', 'bodegaDestino', 'user'])
            ->where('tipo', 'Traslado')
            ->when($request->bodega_origen_id, fn($q) =>
                $q->where('bodega_origen_id', $request->bodega_origen_id))
            ->when($request->bodega_destino_id, fn($q) =>
                $q->where('bodega_destino_id', $request->bodega_destino_id))
            ->when($request->fecha_inicio, fn($q) =>
                $q->whereDate('created_at', '>=', $request->fecha_inicio))
            ->when($request->fecha_fin, fn($q) =>
                $q->whereDate('created_at', '<=', $request->fecha_fin))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('traslados.index', compact('traslados', 'bodegasOrigen', 'bodegasDestino'));
    }

    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $bodegasOrigen = Bodega::where('inhabilitado', 0)->get();
        $bodegasDestino = Bodega::where('inhabilitado', 0)->where('id', '!=', self::BODEGA_FACTURAS_ID)->get();

        return view('traslados.create', compact('bodegasOrigen', 'bodegasDestino'));
    }

    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $request->validate([
            'bodega_origen_id' => 'required|different:bodega_destino_id',
            'bodega_destino_id' => 'required',
            'fecha' => 'required|date|before_or_equal:today',
            'observacion' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|numeric|min:0.01'
        ]);

        try {
            if ($request->bodega_origen_id == $request->bodega_destino_id) {
                throw new \Exception('La bodega de origen y destino no pueden ser la misma.');
            }

             $movimiento = null;

             DB::transaction(function () use ($request, &$movimiento) {

                $movimiento = Movimiento::create([
                    'tipo' => 'Traslado',
                    'estatus_traslado' => 'enviado',
                    'bodega_origen_id' => $request->bodega_origen_id,
                    'bodega_destino_id' => $request->bodega_destino_id,
                    'fecha' => $request->fecha,
                    'observacion' => $request->observacion,
                    'user_id' => auth()->id()
                ]);

                foreach ($request->productos as $p) {

                    $productoId = $p['producto_id'];
                    $cantidad = $p['cantidad'];

                    $prod = Producto::find($productoId);

                    if (strtolower($prod->unidad) == 'pieza' || strtolower($prod->unidad) == 'pza') {

                        if (floor($cantidad ) != $cantidad ) {
                            return back()->with('error',
                                'La cantidad para productos por PIEZA debe ser entera');
                        }

                    }

                    //INVENTARIO ORIGEN
                    $invOrigen = Inventario::where('producto_id', $productoId)
                        ->where('bodega_id', $request->bodega_origen_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$invOrigen || $invOrigen->cantidad < $cantidad) {
                        throw new \Exception("Stock insuficiente en bodega origen.");
                    }

                    $invOrigen->decrement('cantidad', $cantidad);

                    $movimiento->movimientoDetalles()->create([
                        'producto_id' => $productoId,
                        'cantidad' => $cantidad
                    ]);
                }
            });

            return redirect()->route('traslados.show', $movimiento->id)->with('success', 'Traslado enviado correctamente.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $traslado = Movimiento::with([
            'movimientoDetalles.producto',
            'bodegaOrigen',
            'bodegaDestino',
            'user'
        ])->findOrFail($id);

        return view('traslados.show', compact('traslado'));
    }

    public function edit(Movimiento $traslado)
    {
        if (auth()->user()->esConsultor() || $traslado->estatus_traslado !== 'enviado' || $traslado->cancelado) {
            abort(403);
        }

        $traslado->load(['movimientoDetalles.producto', 'bodegaOrigen', 'bodegaDestino', 'user']);

        return view('traslados.edit', compact('traslado'));
    }

    public function update(Request $request, Movimiento $traslado)
    {
        if (auth()->user()->esConsultor() || $traslado->estatus_traslado !== 'enviado' || $traslado->cancelado) {
            abort(403);
        }

        $request->validate([
            'fecha' => 'required|date|before_or_equal:today',
            'observacion' => 'nullable|string',
        ]);

        $traslado->update([
            'fecha' => $request->fecha,
            'observacion' => $request->observacion,
        ]);

        return redirect()->route('traslados.show', $traslado)->with('success', 'Traslado actualizado correctamente.');
    }

    public function createFromFactura($id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $factura = Factura::with('detalles.producto')->findOrFail($id);
        $bodegas = Bodega::where('inhabilitado', 0)->where('id', '!=', self::BODEGA_FACTURAS_ID)->get();

        foreach ($factura->detalles as $detalle) {
            $detalle->pendiente = max(0, (float) $detalle->cantidad - $this->obtenerCantidadTrasladadaParaDetalle($detalle));
        }

        return view('traslados.from_factura', compact('factura','bodegas'));
    }

    public function storeFromFactura(Request $request, $facturaId)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $request->validate([
            'bodega_destino_id' => 'required|exists:bodegas,id',
            'productos' => 'required|array|min:1',
            'productos.*.factura_detalle_id' => 'required|integer|exists:facturas_detalle,id',
            'productos.*.cantidad' => 'nullable|numeric|min:0.01',
        ]);

        try {
            $factura = Factura::with('detalles')->findOrFail($facturaId);

            DB::transaction(function () use ($request, $factura) {

                $movimiento = Movimiento::create([
                    'tipo' => 'Traslado',
                    'estatus_traslado' => 'enviado',
                    'bodega_origen_id' => self::BODEGA_FACTURAS_ID,
                    'bodega_destino_id' => $request->bodega_destino_id,
                    'user_id' => auth()->id(),
                    'cancelado' => 0,
                    'fecha' => now()
                ]);

                foreach ($request->productos as $p) {

                    if(empty($p['cantidad'])) continue;

                    $facturaDetalleId = $p['factura_detalle_id'];
                    $cantidad = $p['cantidad'];

                    $detalle = $factura->detalles()->where('id', $facturaDetalleId)->first();
                    if (!$detalle) {
                        throw new \Exception("Detalle de factura no encontrado.");
                    }

                    $productoId = $detalle->producto_id;
                    $cantidadSolicitada = (float) $cantidad;

                    $pendienteFactura = max(0, (float) $detalle->cantidad - $this->obtenerCantidadTrasladadaParaDetalle($detalle));

                    if (round($pendienteFactura - $cantidadSolicitada, 8) < 0) {
                        throw new \Exception("La cantidad solicitada supera la cantidad pendiente de la factura.");
                    }

                    $invOrigen = Inventario::where('producto_id', $productoId)
                        ->where('bodega_id', self::BODEGA_FACTURAS_ID)
                        ->lockForUpdate()
                        ->first();

                    if (!$invOrigen) {
                        $invOrigen = Inventario::create([
                            'producto_id' => $productoId,
                            'bodega_id' => self::BODEGA_FACTURAS_ID,
                            'cantidad' => 0,
                        ]);
                    }

                    $stockActual = (float) $invOrigen->cantidad;

                    if ($stockActual <= 0 && round($pendienteFactura - $cantidadSolicitada, 8) >= 0) {
                        $invOrigen->cantidad = $pendienteFactura;
                        $invOrigen->save();
                        $stockActual = (float) $invOrigen->cantidad;
                    }

                    if (round($stockActual - $cantidadSolicitada, 8) < 0) {
                        throw new \Exception("Stock insuficiente.");
                    }

                    $invOrigen->decrement('cantidad', $cantidad);

                    $movimiento->movimientoDetalles()->create([
                        'producto_id' => $productoId,
                        'cantidad' => $cantidad,
                        'factura_detalle_id' => $detalle->id
                    ]);
                }

                $movimiento->update([
                    'factura_id' => $factura->id
                ]);

            });

            return redirect()->route('traslados.index')
                ->with('success', 'Traslado generado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateEstado(Request $request, Movimiento $traslado)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        if ($request->estado == 'cancelada') {

            DB::transaction(function () use ($traslado) {

                foreach ($traslado->movimientoDetalles as $d) {

                    $inv = Inventario::where('producto_id', $d->producto_id)
                        ->where('bodega_id', $traslado->bodega_origen_id)
                        ->first();

                    if ($inv) {
                        $inv->increment('cantidad', $d->cantidad);
                    }

                    /* $invDestino = Inventario::where('producto_id', $d->producto_id)
                        ->where('bodega_id', $traslado->bodega_destino_id)
                        ->first();
                    if ($invDestino) {
                        $invDestino->decrement('cantidad', $d->cantidad);
                    } */
                }

                $traslado->update([
                    'estatus_traslado' => 'cancelado',
                    'cancelado' => 1
                ]);
            });

        }

        return back()->with('success', 'Traslado cancelado');
    }

    protected function obtenerCantidadTrasladadaParaDetalle(FacturaDetalle $detalle): float
    {
        return (float) DB::table('movimientos_detalle as md')
            ->join('movimientos as m', 'm.id', '=', 'md.movimiento_id')
            ->where('md.factura_detalle_id', $detalle->id)
            ->where('m.cancelado', 0)
            ->sum('md.cantidad');
    }

    public function recibir($id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        try {

            DB::transaction(function () use ($id) {

                $movimiento = Movimiento::with('movimientoDetalles')
                    ->where('tipo', 'Traslado')
                    ->findOrFail($id);

                if ($movimiento->estatus_traslado !== 'enviado') {
                    throw new \Exception('Solo se pueden recibir traslados enviados.');
                }

                foreach ($movimiento->movimientoDetalles as $detalle) {

                    $productoId = $detalle->producto_id;
                    $cantidad = $detalle->cantidad;

                    $invDestino = Inventario::firstOrCreate(
                        [
                            'producto_id' => $productoId,
                            'bodega_id' => $movimiento->bodega_destino_id
                        ],
                        ['cantidad' => 0]
                    );

                    $invDestino->increment('cantidad', $cantidad);
                }

                $movimiento->update([
                    'estatus_traslado' => 'completado'
                ]);

            });

            return back()->with('success', 'Traslado recibido correctamente.');

        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());

        }
    }

    public function perdido($id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        try {

            DB::transaction(function () use ($id) {

                $movimiento = Movimiento::with('movimientoDetalles')
                    ->where('tipo', 'Traslado')
                    ->findOrFail($id);

                if ($movimiento->estatus_traslado !== 'enviado') {
                    throw new \Exception('Solo se pueden marcar como perdido traslados enviados.');
                }

                // Crear movimiento de desecho
                $desecho = Movimiento::create([
                    'tipo' => 'Desecho',
                    'bodega_origen_id' => $movimiento->bodega_origen_id,
                    'fecha' => now(),
                    'user_id' => auth()->id(),
                    'observacion' => 'Desecho generado por traslado perdido #' . $movimiento->id
                ]);

                foreach ($movimiento->movimientoDetalles as $detalle) {

                    $productoId = $detalle->producto_id;
                    $cantidad = $detalle->cantidad;

                    // Guardar detalle del desecho
                    $desecho->movimientoDetalles()->create([
                        'producto_id' => $productoId,
                        'cantidad' => $cantidad
                    ]);

                }

                // Marcar traslado perdido
                $movimiento->update([
                    'estatus_traslado' => 'perdido'
                ]);

            });

            return back()->with('success', 'Traslado marcado como perdido.');

        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());

        }
    }
}
