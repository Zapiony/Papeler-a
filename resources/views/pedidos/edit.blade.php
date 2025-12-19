@extends('layouts.app')
@section('titulo', 'Editar Pedido')
@section('contenido')
<h1>Editar Pedido</h1>
<form action="{{ route('pedidos.update', $pedido) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Producto (Solo letras)*</label>
        <input type="text" name="producto" pattern="[A-Za-z]+" class="form-control" value="{{ $pedido->producto }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Cliente (Solo letras) *</label>
        <input type="text" name="cliente" pattern="[A-Za-z]+" class="form-control" value="{{ $pedido->cliente }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono (Solo números) *</label>
        <input type="number" name="telefono" class="form-control" min=0 value="{{ $pedido->telefono }}" required>
        @error('telefono')
            <small style="color: red;">Error: El número debe tener una longuitud de 7 a 10 números</small>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Estado *</label>
        <select name="estado" class="form-select" required>
            <option value="Pendiente" {{ $pedido->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="Pedido al Proveedor" {{ $pedido->estado == 'Pedido al Proveedor' ? 'selected' : '' }}>Pedido al Proveedor</option>
            <option value="Recibido" {{ $pedido->estado == 'Recibido' ? 'selected' : '' }}>Recibido</option>
            <option value="Avisado" {{ $pedido->estado == 'Avisado' ? 'selected' : '' }}>Avisado</option>
            <option value="Entregado" {{ $pedido->estado == 'Entregado' ? 'selected' : '' }}>Entregado</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="3">{{ $pedido->observaciones }}</textarea>
    </div>
    <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
@endsection