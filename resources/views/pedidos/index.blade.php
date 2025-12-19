@extends('layouts.app')
@section('titulo', 'Pedidos')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h1>Pedidos Especiales</h1>
    <a href="{{ route('pedidos.create') }}" class="btn btn-primary">Nuevo Pedido</a>
</div>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Telefono</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->cliente }}</td>
                <td>{{ $pedido->producto }}</td>
                <td>{{ $pedido->telefono }}</td>
                <td>{{ $pedido->estado }}</td>
                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection