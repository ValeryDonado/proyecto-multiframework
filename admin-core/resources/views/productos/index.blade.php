@extends('layouts.app')
@section('content')

<div class="container">
    <h1>Productos</h1>
    <a href="{{route('productos.create')}}">Nuevo producto</a>

    <table class="table">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoria</th>
        </tr>
        @foreach($productos as $producto)
        <tr>
            <td>{{$producto->nombre}}</td>
            <td>{{$producto->precio}}</td>
            <td>{{$producto->stock}}</td>
            <td>{{$producto->categoria->nombre}}</td>

            <td>
                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning btn-sm"> Editar </a>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection