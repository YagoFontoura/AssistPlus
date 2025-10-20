<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Solicitante;
use Illuminate\Http\Request;

class solicitanteController extends Controller
{
    public function index() {
        $solicitantes = $this->getSolicitante();
        return view('solicitante', compact('solicitantes'));
    }
    private function getSolicitante() {
        $solicitante = solicitante::all();
        return $solicitante;
    }

    public function storeSolicitante(Request $request) {
        $request->validate(['nm_solicitante' => 'required|string|max:255']);
        $request->validate(['ds_local_trabalho' => 'required|string|max:255']);
        $request->validate(['ds_profissao' => 'required|string|max:255']);

        Solicitante::create([
            'NM_SOLICITANTE'=> $request->input('nm_solicitante'),
            'DS_LOCAL_TRABALHO'=> $request->input('ds_local_trabalho'),
            'DS_PROFISSAO'=> $request->input('ds_profissao')
        ]);

        return redirect()->back()->with('success', 'Status inserido com sucesso!');
    }
    public function updateSolicitante(Request $request) {
        $request->validate([
            'id' => 'required|string|max:11',
            'nm_solicitante' => 'required|string|max:255',
            'ds_local_trabalho' => 'required|string|max:255',
            'ds_profissao' => 'required|string|max:255',
        ]);

        $solicitante = Solicitante::findOrFail($request->input('id'));

        $solicitante->update([
            'NM_SOLICITANTE' => $request->input('nm_solicitante'),
            'DS_LOCAL_TRABALHO' => $request->input('ds_local_trabalho'),
            'DS_PROFISSAO' => $request->input('ds_profissao'),
        ]);

        return redirect()->back()->with('success', 'Solicitante atualizado com sucesso!');
    }

    public function deleteSolicitante($CD_TIP_PED) {
        $destroySolicitante = Solicitante::findOrFail($CD_TIP_PED);
        $destroySolicitante->delete();

        return redirect()->back()->with('success', 'Pedido realizado');
    }
}
