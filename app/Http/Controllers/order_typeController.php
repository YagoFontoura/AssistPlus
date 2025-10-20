<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderType;
use App\Models\Categoria;
use Illuminate\Http\Request;

class order_typeController extends Controller
{
    public function index()
    {
        $tipos_pedidos = $this->getOrder_Type();
        $categorias = $this->getCategorias();
        return view('pedido', compact('tipos_pedidos', 'categorias'));
    }

    private function getOrder_Type()
    {
        $tipos_pedidos = OrderType::all();
        return $tipos_pedidos;
    }

    private function getCategorias()
    {
        $categorias = Categoria::all();
        return $categorias;
    }

    public function storeOrder_Type(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'categoria' => 'required|int',

        ]);

        OrderType::create([
            'DS_TIP_PED' => $request->input('name'),
            'CD_CATEGORIA' => $request->input('categoria'),
        ]);

        return redirect()->back()->with('success', 'Status inserido com sucesso!');
    }
    public function updateOrder_Type(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:11',
            'ds_pedido' => 'required|string|max:255',
            'categoria' => 'required|int',
        ]);

        $status = OrderType::findOrFail($request->input('id'));

        $status->update([
            'DS_TIP_PED' => $request->input('ds_pedido'),
            'CD_CATEGORIA' => $request->input('categoria'),
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function destroyOrder_type($CD_TIP_PED)
    {
        $destroyOrderType = OrderType::findOrFail($CD_TIP_PED);
        $destroyOrderType->delete();

        return redirect()->back()->with('success', 'Pedido realizado');
    }
}
