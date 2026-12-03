@extends('layouts.app')

@section('content')

{{-- Encabezado --}}
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 aparece" style="--i:0">
    <div>
        <p class="fecha-dash mb-1">{{ now()->locale('es')->translatedFormat('l j \d\e F, Y') }}</p>
        <h1 class="mb-0">Dashboard</h1>
        <p class="subtitulo-admin mb-0">Resumen de tu inventario</p>
    </div>
    <a href="{{ route('productos.create') }}" class="btn btn-flor">+ Nuevo producto</a>
</div>

{{-- Tarjetas de colores --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="tarjeta-color fondo-lima aparece" style="--i:1">
            <p class="tarjeta-etiqueta">Productos</p>
            <p class="tarjeta-valor" data-valor="{{ $totalProductos }}">0</p>
            <p class="tarjeta-nota">en {{ $totalCategorias }} categorías</p>
            <i class="bi bi-flower1 adorno"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tarjeta-color fondo-musgo aparece" style="--i:2">
            <p class="tarjeta-etiqueta">Unidades en stock</p>
            <p class="tarjeta-valor" data-valor="{{ $totalUnidades }}">0</p>
            <p class="tarjeta-nota">{{ $stockBajo }} productos con stock bajo</p>
            <i class="bi bi-box-seam adorno"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="tarjeta-color fondo-vino aparece" style="--i:3">
            <p class="tarjeta-etiqueta">Valor del inventario</p>
            <p class="tarjeta-valor" data-valor="{{ round($valorInventario) }}" data-formato="dinero">0</p>
            <p class="tarjeta-nota">precio promedio ${{ number_format($precioPromedio, 0, ',', '.') }}</p>
            <i class="bi bi-cash-coin adorno"></i>
        </div>
    </div>
</div>

{{-- Últimos productos y estadísticas --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="panel-dash aparece" style="--i:4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="panel-titulo">Últimos productos</h2>
                    <p class="panel-sub">Los 5 agregados más recientemente</p>
                </div>
                <a href="{{ route('productos.index') }}" class="enlace-ver">Ver todos</a>
            </div>

            <div class="table-responsive">
                <table class="table tabla-lista">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th class="text-center">Stock</th>
                            <th class="text-end">Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recientes as $p)
                            @php
                                $clase = $p->stock == 0 ? 'circulo-agotado' : ($p->stock <= 5 ? 'circulo-bajo' : 'circulo-ok');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($p->ruta_imagen)
                                            <img src="{{ asset('storage/' . $p->ruta_imagen) }}" alt="{{ $p->nombre }}" class="mini-foto">
                                        @else
                                            <div class="mini-foto sin-foto"></div>
                                        @endif
                                        <span class="item-nombre">{{ $p->nombre }}</span>
                                    </div>
                                </td>
                                <td><span class="etiqueta">{{ $p->categoria->nombre }}</span></td>
                                <td class="text-center"><span class="circulo-stock {{ $clase }}">{{ $p->stock }}</span></td>
                                <td class="text-end">${{ number_format($p->precio, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 vacio">Aún no hay productos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-dash aparece" style="--i:5">
            <h2 class="panel-titulo">Estadísticas</h2>
            <p class="panel-sub">Estado de los productos por categoría</p>
            <div class="grafica"><canvas id="graficaEstado"></canvas></div>
        </div>
    </div>
</div>

{{-- Reparto y crecimiento --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel-dash aparece" style="--i:6">
            <h2 class="panel-titulo">Reparto del stock</h2>
            <p class="panel-sub">Unidades por categoría</p>
            <div class="grafica"><canvas id="graficaReparto"></canvas></div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel-dash aparece" style="--i:7">
            <h2 class="panel-titulo">Crecimiento del catálogo</h2>
            <p class="panel-sub">Productos agregados en los últimos 6 meses</p>
            <div class="grafica"><canvas id="graficaCrecimiento"></canvas></div>
        </div>
    </div>
</div>

{{-- Datos para las gráficas --}}
@php
    $datosDashboard = [
        'estado' => $estado,
        'reparto' => $reparto,
        'crecimiento' => $crecimiento,
    ];
@endphp

<script>
    window.datosDashboard = @json($datosDashboard);
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endsection