<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'producto',
        'cliente',
        'telefono',
        'estado',
        'observaciones'
    ];


    public static function getPedidos()
    {
        return self::orderBy('created_at', 'desc')->get();
    }

    public static function getPedidoById($id)
    {
        return self::find($id);
    }

    public static function createPedido(Request $request)
    {
        return self::create($request->all());
    }

    public function updatePedido(Request $request)
    {
        return $this->update($request->all());
    }

    public static function deletePedido(Pedido $pedido)
    {
        $pedido->delete();
    }
}