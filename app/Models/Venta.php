<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
use App\Models\Bodega;
use App\Models\VentasDetalle;
use App\Models\User;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'bodega_id',
        'folio',
        'fecha',
        'total',
        'estado',
        'observacion',
        'comprobante',
        'cancelado',
        'motivo_cancelacion',
        'user_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function bodega()
    {
        return $this->belongsTo(Bodega::class);
    }

    public function detalles()
    {
        return $this->hasMany(VentasDetalle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
