@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="mb-0">Inventario</h1>
            <p class="subtitulo-admin mb-0">{{ $productos->count() }} productos registrados</p>
        </div>
        <a href="{{ route('productos.create') }}" class="btn btn-flor">+ Nuevo producto</a>
    </div>

    <div class="caja-tabla table-responsive">
        <table class="table tabla-inventario">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th class="text-center">Stock</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                <tr>
                    <td>
                        @if ($producto->ruta_imagen)
                            <img src="{{ asset('storage/' . $producto->ruta_imagen) }}" alt="{{ $producto->nombre }}" class="mini-foto">
                        @else
                            <div class="mini-foto sin-foto"></div>
                        @endif
                    </td>
                    <td class="nombre-producto">{{ $producto->nombre }}</td>
                    <td><span class="etiqueta">{{ $producto->categoria->nombre }}</span></td>
                    <td>${{ number_format($producto->precio, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if ($producto->stock == 0)
                            <span class="stock stock-agotado">{{ $producto->stock }}</span>
                        @elseif ($producto->stock <= 5)
                            <span class="stock stock-bajo">{{ $producto->stock }}</span>
                        @else
                            <span class="stock stock-ok">{{ $producto->stock }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-editar">Editar</a>

                        <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-borrar">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 vacio">Aún no hay productos. Crea el primero con "Nuevo producto".</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection