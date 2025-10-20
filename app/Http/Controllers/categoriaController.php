<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class categoriaController extends Controller
{
    public function index()
    {
        $categorias = $this->getCategorias();
        return view('categoria', compact(var_name: 'categorias'));
    }

    private function getCategorias()
    {
        $categorias = Categoria::all();
        return $categorias;
    }
    public function storeCategoria(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        Categoria::create([
            'DS_CATEGORIA' => $request->input('name'),
        ]);

        return redirect()->back()->with('success', 'Status inserido com sucesso!');
    }
    public function updateCategoria(Request $request)
    {
        $request->validate([
            'id' => 'required|string|max:11',
            'ds_categoria' => 'required|string|max:255',
        ]);

        $status = Categoria::findOrFail($request->input('id'));

        $status->update([
            'DS_CATEGORIA' => $request->input('ds_categoria'),
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function destroyCategoria($CD_CATEGORIA)
    {
        $destroyCategoria = Categoria::findOrFail($CD_CATEGORIA);
        $destroyCategoria->delete();

        return redirect()->back()->with('success', 'Pedido realizado');
    }
}
