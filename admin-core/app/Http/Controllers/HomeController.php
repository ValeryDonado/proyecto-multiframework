<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;

class HomeController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->get();

        // Tarjetas de colores
        $totalProductos = $productos->count();
        $totalUnidades = $productos->sum('stock');
        $valorInventario = $productos->sum(fn ($p) => $p->precio * $p->stock);
        $precioPromedio = $totalProductos ? round($productos->avg('precio')) : 0;
        $totalCategorias = Categoria::count();
        $stockBajo = $productos->where('stock', '>', 0)->where('stock', '<=', 5)->count();

        // Últimos productos agregados
        $recientes = $productos->sortByDesc('created_at')->take(5)->values();

        // Productos agrupados por categoría
        $porCategoria = $productos->groupBy(fn ($p) => $p->categoria->nombre);

        // Estadísticas: estado de los productos por categoría (barras apiladas)
        $estado = [
            'labels' => $porCategoria->keys(),
            'disponible' => $porCategoria->map(fn ($g) => $g->where('stock', '>', 5)->count())->values(),
            'bajo' => $porCategoria->map(fn ($g) => $g->where('stock', '>', 0)->where('stock', '<=', 5)->count())->values(),
            'agotado' => $porCategoria->map(fn ($g) => $g->where('stock', 0)->count())->values(),
        ];

        // Reparto de unidades por categoría (dona)
        $reparto = [
            'labels' => $porCategoria->keys(),
            'unidades' => $porCategoria->map(fn ($g) => $g->sum('stock'))->values(),
        ];

        // Crecimiento del catálogo en los últimos 6 meses
        $meses = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));

        $crecimiento = [
            'labels' => $meses->map(fn ($m) => ucfirst(rtrim($m->locale('es')->translatedFormat('M'), '.')))->values(),
            'nuevos' => $meses->map(fn ($m) => $productos
                ->filter(fn ($p) => $p->created_at->format('Y-m') === $m->format('Y-m'))
                ->count())->values(),
            'acumulado' => $meses->map(fn ($m) => $productos
                ->filter(fn ($p) => $p->created_at->lte($m->copy()->endOfMonth()))
                ->count())->values(),
        ];

        return view('home', compact(
            'totalProductos', 'totalUnidades', 'valorInventario', 'precioPromedio',
            'totalCategorias', 'stockBajo', 'recientes',
            'estado', 'reparto', 'crecimiento'
        ));
    }
}