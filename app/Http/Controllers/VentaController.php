<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\VentasExport;
use App\Models\Venta;
use App\Models\Inventario;
use App\Models\Movimiento;
use App\Models\VentasDetalle;
use App\Models\Producto;
use App\Models\Bodega;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $bodegas = Bodega::where('id', '!=', 1)->get();
        $query = Venta::with(['cliente','bodega','user']);

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('bodega_id')) {
            $query->where('bodega_id', $request->bodega_id);
        }

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $ventas = $query->latest()->paginate(10);

        return view('ventas.index', compact('ventas', 'bodegas'));
    }

    public function export(Request $request)
    {
        return Excel::download(
            new VentasExport(
                $request->bodega_id,
                $request->cliente_id,
                $request->fecha_inicio,
                $request->fecha_fin
            ),
            'ventas.xlsx'
        );
    }

    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $bodegas = Bodega::where('id', '!=', 1)->get(); // Excluir bodega central
        $clientes = Cliente::all();    

        return view('ventas.create', compact('bodegas', 'clientes'));
    }

    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'bodega_id' => 'required|exists:bodegas,id',
            'folio' => 'required|string',
            'fecha' => 'required|date|before_or_equal:today',
            'observacion' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::transaction(function () use ($request) {

                $rutaComprobante = null;
                
                if ($request->hasFile('comprobante')) {
                    #Local
                    /* $rutaComprobante = $archivo->storeAs(
                        'comprobantes',
                        $nombre,
                        'public'
                    ); */
                    
                    #Producción
                    $archivo = $request->file('comprobante');

                    $nombre = time() . '_' . $archivo->getClientOriginalName();

                    $destino = base_path('../public_html/storage/comprobantes');
                    // Crear carpeta si no existe
                    if (!file_exists($destino)) {
                        mkdir($destino, 0755, true);
                    }
                    // Mover archivo
                    $archivo->move($destino, $nombre);
                    // Guardar ruta en BD
                    $rutaComprobante = 'comprobantes/' . $nombre;
                }

                if (Venta::where('folio', $request->folio)->exists()) {
                    throw new \Exception("El folio ya existe");
                }

                $venta = Venta::create([
                    'cliente_id' => $request->cliente_id,
                    'bodega_id' => $request->bodega_id,
                    'folio' => $request->folio,
                    'fecha' => $request->fecha,
                    'total' => 0,
                    'estado' => 'pendiente',
                    'observacion' => $request->observacion,
                    'comprobante' => $rutaComprobante,
                    'cancelado' => 0,
                    'user_id' => auth()->id()
                ]);

                $total = 0;

                foreach ($request->productos as $p) {

                    if(empty($p['cantidad'])) continue;

                    $productoId = $p['producto_id'];
                    $cantidad = $p['cantidad'];
                    $precio = Producto::find($productoId)->precio;

                    $prod = Producto::find($productoId);

                    if (strtolower($prod->unidad) == 'pieza' || strtolower($prod->unidad) == 'pza') {

                        if (floor($cantidad) != $cantidad) {
                            return back()->with('error',
                                'La cantidad para productos por PIEZA debe ser entera');
                        }

                    }

                    $inv = Inventario::where('producto_id', $productoId)
                        ->where('bodega_id', $request->bodega_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$inv || $inv->cantidad < $cantidad) {
                        throw new \Exception("Stock insuficiente");
                    }

                    $inv->decrement('cantidad', $cantidad);

                    $importe = $cantidad * $precio;

                    $venta->detalles()->create([
                        'producto_id' => $productoId,
                        'cantidad' => $cantidad,
                        'precio' => $precio
                    ]);

                    $total += $importe;
                }

                $venta->update(['total' => $total]);

                // movimiento
                $movimiento = Movimiento::create([
                    'tipo' => 'venta',
                    'bodega_origen_id' => $request->bodega_id,
                    'user_id' => auth()->id(),
                    'fecha' => now(),
                    'venta_id' => $venta->id
                ]);

                foreach ($venta->detalles as $d) {
                    $movimiento->movimientoDetalles()->create([
                        'producto_id' => $d->producto_id,
                        'cantidad' => $d->cantidad
                    ]);
                }

            });

            return redirect()->route('ventas.index')
                ->with('success', 'Venta registrada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar venta: ' . $e->getMessage())->withInput();
        }   
    }

    public function updateEstado(Request $request, Venta $venta)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $motivoCancelacion = null;
        if ($request->estado === 'cancelada') {
            $validated = $request->validate([
                'motivo_cancelacion' => 'required|string|max:1000',
            ]);
            $motivoCancelacion = $validated['motivo_cancelacion'];
        }
        
        if ($request->estado == 'cancelada') {

            DB::transaction(function () use ($venta, $motivoCancelacion) {

                foreach ($venta->detalles as $d) {

                    $inv = Inventario::where('producto_id', $d->producto_id)
                        ->where('bodega_id', $venta->bodega_id)
                        ->first();

                    if ($inv) {
                        $inv->increment('cantidad', $d->cantidad);
                    }
                }

                $venta->update([
                    'estado' => 'cancelada',
                    'cancelado' => 1,
                    'motivo_cancelacion' => $motivoCancelacion,
                ]);
            });

        } else {
            $venta->update(['estado' => 'pagada']);
        }

        return back()->with('success', 'Estado actualizado');
    }

    public function edit(Venta $venta)
    {
        if (auth()->user()->esConsultor() || $venta->estado !== 'pendiente') {
            abort(403);
        }

        $venta->load('detalles.producto');

        return view('ventas.edit', compact('venta'));
    }

    public function update(Request $request, Venta $venta)
    {
        if (auth()->user()->esConsultor() || $venta->estado !== 'pendiente') {
            abort(403);
        }

        $request->validate([
            'fecha' => 'required|date|before_or_equal:today',
            'observacion' => 'nullable|string',
        ]);

        $venta->update([
            'fecha' => $request->fecha,
            'observacion' => $request->observacion,
        ]);

        return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente');
    }

    public function show($id)
    {
        $venta = Venta::with([
            'cliente',
            'bodega',
            'user',
            'detalles.producto'
        ])->findOrFail($id);

        foreach ($venta->detalles as $d) {
            $d->importe = $d->cantidad * $d->precio;
        }

        return view('ventas.show', compact('venta'));
    }
}
