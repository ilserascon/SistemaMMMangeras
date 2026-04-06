<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Producto;
use App\Models\Bodega;
use App\Models\Inventario;
use App\Models\Venta;
use App\Models\Factura;
use App\Models\Movimiento;

use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {

        /* // =========================
        // INDICADORES
        // =========================

        $totalProductos = Producto::count();

        $totalBodegas = Bodega::count();

        $stockBajo = Inventario::where('cantidad', '<=', 5)
            ->count();

        $ventasHoy = Venta::whereDate(
            'created_at',
            Carbon::today()
        )->sum('total');
         */

        // =========================
        // PRODUCTOS BAJO STOCK
        // =========================

        $productosBajoStock = Inventario::with(
                'producto',
                'bodega'
            )
            ->where('cantidad', '<=', 5)->where('bodega_id','<>', 1)
            ->orderBy('cantidad')
            ->take(10)
            ->get();


        // =========================
        // VENTAS ÚLTIMOS 7 DÍAS
        // =========================
        /*$ventasSemana = Venta::selectRaw(
            'DATE(created_at) as fecha,
            SUM(total) as total'
        )
        ->where(
            'created_at',
            '>=',
            Carbon::now()->subDays(7)
        )
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('fecha')
        ->get();*/


        // =========================
        // INVENTARIO POR BODEGA
        // =========================

        $inventarioPorBodega = Inventario::selectRaw(
            'bodega_id,
             SUM(cantidad) as total'
        )
        ->groupBy('bodega_id')
        ->with('bodega')
        ->get();

        // =========================
        // ÚLTIMOS MOVIMIENTOS
        // =========================

        // Últimas notas
        $ultimasNotas = Venta::latest()
            ->take(5)
            ->get();

        // Últimos movimientos tipo traslado
        $ultimosTraslados = Movimiento::where('tipo', 'traslado')
            ->latest()
            ->take(5)
            ->get();

        // Últimas devoluciones
        $ultimasDevoluciones = Movimiento::where('tipo', 'devolucion')
            ->latest()
            ->take(5)
            ->get();

        // Últimas facturas
        $ultimasFacturas = Factura::latest()
            ->take(5)
            ->get();


        // =========================
        // RETORNAR VISTA
        // =========================

        return view(
            'dashboard.index',
            compact(
                //'totalProductos',
                //'totalBodegas',
                //'stockBajo',
                //'ventasHoy',
                'productosBajoStock',
                //'ventasSemana',
                //'inventarioPorBodega',

                // NUEVO
                'ultimasNotas',
                'ultimosTraslados',
                'ultimasDevoluciones',
                'ultimasFacturas'
            )
        );
    }
}