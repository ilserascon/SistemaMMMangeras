<?php

namespace App\Exports;

use App\Models\Factura;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class FacturasExport implements FromView
{
    public function __construct(
        private $folio = null,
        private $fechaInicio = null,
        private $fechaFin = null
    ) {
    }

    public function view(): View
    {
        $facturas = Factura::with('user')
            ->when($this->folio, function ($query) {
                $query->where('folio', 'like', '%' . $this->folio . '%');
            })
            ->when($this->fechaInicio && $this->fechaFin, function ($query) {
                $query->whereBetween('fecha', [$this->fechaInicio, $this->fechaFin]);
            })
            ->when($this->fechaInicio && !$this->fechaFin, function ($query) {
                $query->whereDate('fecha', '>=', $this->fechaInicio);
            })
            ->when($this->fechaFin && !$this->fechaInicio, function ($query) {
                $query->whereDate('fecha', '<=', $this->fechaFin);
            })
            ->orderByDesc('fecha')
            ->get();

        return view('facturas.export', compact('facturas'));
    }
}