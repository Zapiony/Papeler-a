<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::getPedidos();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        return view('pedidos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto'=> 'required|string|max:255',
            'cliente' => 'required|string|max:100',
            'telefono' => 'required|numeric|digits_between:7,10',
            'estado' => 'required|in:Pendiente,Pedido al proveedor,Recibido,Avisado,Entregado',
            'observaciones' => 'nullable|string|max:500',
        ]);

        Pedido::createPedido($request);
        return redirect()->route('pedidos.index')->with('success', 'Pedido registrado correctamente.');
    }

    public function edit(Pedido $pedido)
    {
        return view('pedidos.edit', compact('pedido'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'producto'=> 'required|string|max:255',
            'cliente' => 'required|string|max:100',
            'telefono' => 'required|numeric|digits_between:7,10',
            'estado' => 'required|in:Pendiente,Pedido al proveedor,Recibido,Avisado,Entregado',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $pedido->updatePedido($request);
        return redirect()->route('pedidos.index')->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido)
    {
        Pedido::deletePedido($pedido);
        
        return redirect()->route('pedidos.index')->with('success', 'El pedido ha sido eliminado.');
    }
}