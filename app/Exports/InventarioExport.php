<?php

namespace App\Exports;

use App\Models\Inventario;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InventarioExport implements FromView
{
    protected $bodega_id;
    protected $codigo;
    protected $existencia;

    public function __construct($bodega_id, $codigo, $existencia)
    {
        $this->bodega_id = $bodega_id;
        $this->codigo = $codigo;
        $this->existencia = $existencia;
    }

    public function view(): View
    {
        $inventarios = Inventario::with(['producto', 'bodega'])
            ->when($this->bodega_id, function ($query) {
                $query->where('bodega_id', $this->bodega_id);
            })
            ->when($this->codigo, function ($query) {
                $query->whereHas('producto', function ($q) {
                    $q->where('codigo', 'like', '%' . $this->codigo . '%');
                });
            })
            ->when($this->existencia === 'sin_stock', function ($query) {
                $query->where('cantidad', '<=', 0);
            })
            ->when($this->existencia === 'minimo', function ($query) {
                $query->whereBetween('cantidad', [1, 5]);
            })
            ->when($this->existencia === 'mayor', function ($query) {
                $query->where('cantidad', '>', 5);
            })
            ->get();

        return view('inventarios.export', [
            'inventarios' => $inventarios
        ]);
    }
}
