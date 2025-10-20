<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class areaController extends Controller
{
    public function index() {
        $areas = $this->getArea();
        return view('area', compact('areas'));
    }
    private function getArea() {
        $areas = Area::all();
        return $areas;
    }

    public function storeArea(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);

        Area::create([
            'DS_AREA'=> $request->input('name'),
        ]);

        return redirect()->back()->with('success', 'Status inserido com sucesso!');
    }
    public function updateArea(Request $request) {
        $request->validate([
            'id' => 'required|string|max:11',
            'ds_area' => 'required|string|max:255',
        ]);

        $status = Area::findOrFail($request->input('id'));

        $status->update([
            'DS_AREA' => $request->input('ds_area'),
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function destroyArea($CD_AREA) {
        $destroyArea = Area::findOrFail($CD_AREA);
        $destroyArea->delete();

        return redirect()->back()->with('success', 'Pedido realizado');
    }
}


