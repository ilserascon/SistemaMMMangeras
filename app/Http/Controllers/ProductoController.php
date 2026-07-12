<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Bodega;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductosImport;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $productos = Producto::when($request->codigo, function ($query) use ($request) {
                $query->where('codigo', 'like', "%{$request->codigo}%");
            })
            ->when($request->descripcion, function ($query) use ($request) {
                $query->where('descripcion', 'like', "%{$request->descripcion}%");
            })
            ->paginate(10);
            
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductoRequest $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        Producto::create($request->validated());

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $producto = Producto::findOrFail($id);
        return view('productos.edit', compact('producto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductoRequest $request, string $id)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $producto = Producto::findOrFail($id);
        $producto->update($request->validated());
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function buscar(Request $request)
    {
        $producto = Producto::where('codigo', $request->codigo)
            ->with(['inventarios' => function ($q) use ($request) {
                $q->where('bodega_id', $request->bodega_id);
            }])
            ->first();

        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        $inventario = $producto->inventarios->first();
        $stock = $inventario ? $inventario->cantidad : 0;

        return response()->json([
            'id' => $producto->id,
            'descripcion' => $producto->descripcion,
            'unidad' => $producto->unidad,
            'stock' => $stock,
            'precio' => $producto->precio
        ]);
    }

    public function historial(Producto $producto)
    {
        $historial = $producto->precios()
            ->orderBy('fecha', 'desc')
            ->get();

        return view('productos.historial', compact('producto', 'historial'));
    }

    public function bodegas(Producto $producto)
    {
        $bodegas = DB::table('inventarios')
            ->join('bodegas', 'bodegas.id', '=', 'inventarios.bodega_id')
            ->join('productos', 'productos.id', '=', 'inventarios.producto_id')
            ->where('inventarios.producto_id', $producto->id)
            ->select(
                'bodegas.nombre',
                'inventarios.cantidad',
                'productos.precio',
                DB::raw('inventarios.cantidad * productos.precio as total')
            )->where('inventarios.cantidad', '>', 0)
            ->get();
        
        $totalCantidad = $bodegas->sum('cantidad');
        $totalDinero = $bodegas->sum('total');

        return view('productos.bodegas', compact('producto', 'bodegas', 'totalCantidad', 'totalDinero'));
    }

    public function importView()
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }

        $bodegas = Bodega::all();
        return view('productos.import', compact('bodegas'));
    }

    public function import(Request $request)
    {
        if(auth()->user()->esConsultor()){
            abort(403);
        }
        
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'bodega_id' => 'required'
        ]);

        Excel::import(new ProductosImport($request->bodega_id), $request->file('file'));

        return back()->with('success', 'Productos importados correctamente');
    }

    public function movimientos(Producto $producto)
    {
        //traer los movimientos relacionados con el producto, incluyendo el nombre de las bodegas de origen y destino, el usuario que realizó el movimiento y la fecha
        $movimientos = DB::table('movimientos')
            ->join('movimientos_detalle', 'movimientos.id', '=', 'movimientos_detalle.movimiento_id')
            ->leftJoin('bodegas as origen', 'origen.id', '=', 'movimientos.bodega_origen_id')
            ->leftJoin('bodegas as destino', 'destino.id', '=', 'movimientos.bodega_destino_id')
            ->leftJoin('facturas', 'facturas.id', '=', 'movimientos.factura_id')
            ->join('users', 'users.id', '=', 'movimientos.user_id')
            ->where('movimientos_detalle.producto_id', $producto->id)
            ->select(
                'movimientos.id',
                'movimientos.tipo',
                'movimientos.cancelado as movimiento_cancelado',
                'facturas.cancelado as factura_cancelada',
                'origen.nombre as bodega_origen',
                'destino.nombre as bodega_destino',
                'users.name as usuario',
                'movimientos_detalle.cantidad',
                'movimientos.venta_id',
                'movimientos.created_at'
            )
            ->orderBy('movimientos.created_at', 'desc')
            ->get();
        
        return view('productos.movimiento', compact('producto', 'movimientos'));
    }
}
