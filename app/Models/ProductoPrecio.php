<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoPrecio extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'precio',
        'fecha'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
