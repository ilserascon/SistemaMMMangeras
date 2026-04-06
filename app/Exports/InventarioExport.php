<?php

namespace App\Exports;

use App\Models\Inventario;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InventarioExport implements FromView
{
    protected $bodega_id;
    protected $codigo;

    public function __construct($bodega_id, $codigo)
    {
        $this->bodega_id = $bodega_id;
        $this->codigo = $codigo;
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
            ->get();

        return view('inventarios.export', [
            'inventarios' => $inventarios
        ]);
    }
}
