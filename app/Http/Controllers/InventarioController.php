<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Bodega;
use App\Exports\InventarioExport;
use Maatwebsite\Excel\Facades\Excel;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bodegas = Bodega::all();
        $consultaInventario = Inventario::with(['producto', 'bodega'])
            ->when($request->bodega_id, function ($query) use ($request) {
                $query->where('bodega_id', $request->bodega_id);
            })
            ->when($request->codigo, function ($query) use ($request) {
                $query->whereHas('producto', function ($q) use ($request) {
                    $q->where('codigo', 'like', '%' . $request->codigo . '%');
                });
            })
            ->when($request->existencia === 'sin_stock', function ($query) {
                $query->where('cantidad', '<=', 0);
            })
            ->when($request->existencia === 'minimo', function ($query) {
                $query->whereBetween('cantidad', [1, 5]);
            })
            ->when($request->existencia === 'mayor', function ($query) {
                $query->where('cantidad', '>', 5);
            });

        $inventarios = (clone $consultaInventario)->paginate(15);

        $inventarioBodega = (clone $consultaInventario)->get();
        
        $totalExistencia = $inventarioBodega->sum('cantidad');
        $totalPrecio = $inventarioBodega->sum(function ($inventario) {
            return $inventario->cantidad * $inventario->producto->precio;
        });

        return view('inventarios.index', compact('inventarios', 'bodegas', 'totalExistencia', 'totalPrecio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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


    public function export(Request $request)
    {
        return Excel::download(
            new InventarioExport(
                $request->bodega_id,
                $request->codigo,
                $request->existencia
            ),
            'inventario.xlsx'
        );
    }
}
