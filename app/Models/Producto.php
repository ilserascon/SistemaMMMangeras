<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventario;
use App\Models\MovimientoDetalle;
use App\Models\ProductoPrecio;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'unidad',
        'cprodserv',
        'precio',
    ];

    public function inventarios()
    {
        return $this->hasMany(Inventario::class);
    }

    public function movimientoDetalles()
    {
        return $this->hasMany(MovimientoDetalle::class);
    }

    public function precios()
    {
        return $this->hasMany(ProductoPrecio::class);
    }

    public function ultimoPrecioHistorico()
    {
        return $this->precios()
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->first();
    }

    public function actualizarPrecioHistorico(float $precio)
    {
        $ultimo = $this->ultimoPrecioHistorico();

        if (!$ultimo || (float) $ultimo->precio !== (float) $precio) {
            $this->precios()->create([
                'precio' => $precio,
                'fecha' => now(),
            ]);
        }

        if ((float) $this->precio !== (float) $precio) {
            $this->precio = $precio;
            $this->save();
        }
    }
}
