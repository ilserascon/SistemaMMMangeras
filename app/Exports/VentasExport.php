<?php

namespace App\Exports;

use App\Models\Venta;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class VentasExport implements FromView
{
    protected $bodega_id;
    protected $cliente_id;
    protected $fecha_inicio;
    protected $fecha_fin;

    public function __construct($bodega_id = null, $cliente_id = null, $fecha_inicio = null, $fecha_fin = null)
    {
        $this->bodega_id = $bodega_id;
        $this->cliente_id = $cliente_id;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function view(): View
    {
        $ventas = Venta::with(['cliente', 'bodega'])
            ->when($this->bodega_id, function ($query) {
                $query->where('bodega_id', $this->bodega_id);
            })
            ->when($this->cliente_id, function ($query) {
                $query->where('cliente_id', $this->cliente_id);
            })
            ->when($this->fecha_inicio && $this->fecha_fin, function ($query) {
                $query->whereBetween('fecha', [$this->fecha_inicio, $this->fecha_fin]);
            })
            ->when($this->fecha_inicio && !$this->fecha_fin, function ($query) {
                $query->whereDate('fecha', '>=', $this->fecha_inicio);
            })
            ->when($this->fecha_fin && !$this->fecha_inicio, function ($query) {
                $query->whereDate('fecha', '<=', $this->fecha_fin);
            })
            ->get();

        return view('ventas.export', [
            'ventas' => $ventas
        ]);
    }
}
