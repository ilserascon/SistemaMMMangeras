<?php

namespace App\Imports;

use App\Models\Producto;
use App\Models\Inventario;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\ProductoPrecio;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProductosImport implements ToCollection
{
    protected $bodegaId;

    public function __construct($bodegaId)
    {
        $this->bodegaId = $bodegaId;
    }

    public function collection(Collection $rows)
    {
        
        //Registrar moviminiento de inventario como tipo "Entrada" con la cantidad importada
        $movimiento = Movimiento::create([
            'tipo' => 'Entrada',
            'bodega_destino_id' => $this->bodegaId,
            'user_id' => auth()->id(),
            'fecha' => now(),
            'observacion' => 'Importación de productos'
        ]);

        foreach ($rows as $index => $row) {

            if ($index == 0) continue; // saltar encabezado

            $codigo = $row[0];
            $descripcion = $row[1];
            $unidad = $row[2];
            $stock = $row[3];
            $precio = $row[4];

            if (!$codigo) continue;

            if (!is_numeric($precio) || $precio < 0) 
                return back()->with('error', "Precio inválido en fila " . ($index + 1));
            if (!is_numeric($stock) || $stock < 0)
                return back()->with('error', "Stock inválido en fila " . ($index + 1));

            // 📦 Producto
            $producto = Producto::firstOrCreate(
                ['codigo' => $codigo],
                [
                    'descripcion' => $descripcion,
                    'unidad' => $unidad,
                    'precio' => $precio
                ]
            );

            // 💰 Precio
            ProductoPrecio::create([
                'producto_id' => $producto->id,
                'precio' => $precio
            ]);

            // 📊 Inventario
            $inventario = Inventario::firstOrNew([
                'producto_id' => $producto->id,
                'bodega_id' => $this->bodegaId
            ]);

            $inventario->cantidad = ($inventario->cantidad ?? 0) + $stock;
            $inventario->save();

            // 📄 Detalle de movimiento
            MovimientoDetalle::create([
                'movimiento_id' => $movimiento->id,
                'producto_id' => $producto->id,
                'cantidad' => $stock
            ]);

        }
    }
}
