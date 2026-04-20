<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\Bodega;
use App\Models\Inventario;
use Illuminate\Support\Facades\DB;

class DesechoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Movimiento::with(['movimientoDetalles.producto','bodegaOrigen','user'])
            ->where('tipo', 'desecho');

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
        $desechos = $query->latest()->paginate(10);

        return view('desechos.index', compact('desechos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $bodegas = Bodega::all();

        return view('desechos.create', compact('bodegas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        DB::transaction(function () use ($request) {

            $movimiento = Movimiento::create([
                'tipo' => 'desecho',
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
                        return back()->with('error',
                            'La cantidad para productos por PIEZA debe ser entera');
                    }

                }

                // 🔐 Validar inventario
                $inventario = Inventario::where('producto_id', $productoId)
                    ->where('bodega_id', $request->bodega_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventario || $inventario->cantidad < $cantidad) {
                    throw new \Exception("Stock insuficiente para desecho");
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

        return redirect()->route('desechos.index')
            ->with('success', 'Desecho registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $desecho = Movimiento::with([
            'movimientoDetalles.producto',
            'bodegaOrigen',
            'user'
        ])->findOrFail($id);

        return view('desechos.show', compact('desecho'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function cancelar($id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }
        
        DB::beginTransaction();

        try {

            $movimiento = Movimiento::findOrFail($id);

            foreach ($movimiento->detalles as $detalle) {

                $inventario = Inventario::where(
                    'producto_id',
                    $detalle->producto_id
                )
                ->where(
                    'bodega_id',
                    $movimiento->bodega_id
                )
                ->first();

                // Regresar stock
                $inventario->stock += $detalle->cantidad;
                $inventario->save();
            }

            $movimiento->estado = 'CANCELADO';
            $movimiento->save();

            DB::commit();

            return redirect()
                ->route('desechos.index')
                ->with('success','Desecho cancelado');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->with('error','Error al cancelar');
        }
    }
}
