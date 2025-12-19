@extends('layouts.app')
@section('titulo', 'Nuevo Pedido')
@section('contenido')
<h1>Registrar Pedido</h1>
<form action="{{ route('pedidos.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Producto (Solo letras) *</label>
        <input type="text" name="producto" pattern="[A-Za-z]+" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Cliente (Solo letras) *</label>
        <input type="text" name="cliente" pattern="[A-Za-z]+" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Telefono (Solo números)*</label>
        <input type="number" name="telefono" min=0 class="form-control" required>
        @error('telefono')
            <small style="color: red;">Error: El número debe tener una longuitud de 7 a 10 números</small>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Estado *</label>
        <select name="estado" class="form-select" required>
            <option value="Pendiente">Seleccione una opción...</option>
            <option value="Pendiente">Pendiente</option>
            <option value="Pedido al proveedor">Pedido al proveedor</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="3"></textarea>
    </div>
    <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
@endsection