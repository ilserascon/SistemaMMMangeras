<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\Bodega;
use App\Models\Inventario;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class DevolucionController extends Controller
{
    public function index(Request $request)
    {
        $query = Movimiento::with(['movimientoDetalles.producto','bodegaOrigen','user'])
            ->where('tipo', 'devolucion');

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha', [
                $request->fecha_inicio,
                $request->fecha_fin
            ]);
        } elseif ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        } elseif ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        if ($request->filled('codigo')) {
            $query->whereHas('movimientoDetalles.producto', function ($q) use ($request) {
                $q->where('codigo', 'like', '%' . $request->codigo . '%');
            });
        }

        $devoluciones = $query->latest()->paginate(10);

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $bodegas = Bodega::all();

        return view('devoluciones.create', compact('bodegas'));
    }

    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        DB::transaction(function () use ($request) {

            $movimiento = Movimiento::create([
                'tipo' => 'devolucion',
                'bodega_origen_id' => $request->bodega_id,
                'user_id' => auth()->id(),
                'observacion' => $request->observacion,
                'fecha' => now(),
                'cancelado' => 0
            ]);

            foreach ($request->productos as $p) {

                if(empty($p['cantidad'])) continue;

                $productoId = $p['producto_id'];
                $cantidad = $p['cantidad'];

                $prod = Producto::find($productoId);

                if (strtolower($prod->unidad) == 'pieza') {

                    if (floor($cantidad) != $cantidad) {
                        throw new \Exception('La cantidad para productos por PIEZA debe ser entera');
                    }

                }

                // 🔐 Validar inventario
                $inventario = Inventario::where('producto_id', $productoId)
                    ->where('bodega_id', $request->bodega_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventario || $inventario->cantidad < $cantidad) {
                    throw new \Exception("Stock insuficiente para devolución");
                }

                // 📉 Descontar inventario
                $inventario->decrement('cantidad', $cantidad);

                // 🧾 Guardar detalle
                $movimiento->movimientoDetalles()->create([
                    'producto_id' => $productoId,
                    'cantidad' => $cantidad
                ]);
            }

        });

        return redirect()->route('devoluciones.index')
            ->with('success', 'Devolución registrada correctamente');
    }

    public function show($id)
    {
        $devolucion = Movimiento::with([
            'movimientoDetalles.producto',
            'bodegaOrigen',
            'user'
        ])->findOrFail($id);

        return view('devoluciones.show', compact('devolucion'));
    }
}
