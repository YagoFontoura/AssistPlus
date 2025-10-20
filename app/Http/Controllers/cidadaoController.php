<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cidadao;
use Illuminate\Http\Request;

class cidadaoController extends Controller
{
    public function index()
    {
        $cidadoes = $this->getCidadaos();
        return view('cidadao', compact('cidadoes'));
    }

    private function getCidadaos()
    {
        $cidadaos = Cidadao::orderBy('CD_CIDADAO', 'desc')->paginate(10);
        return $cidadaos;
    }
    public function searchCidadao(Request $request)
    {
        $search = $request->input('search-input');
        $cidadoes = Cidadao::where('NM_CIDADAO', 'like', "%$search%")
            ->orWhere('CD_CIDADAO', 'like', "%$search%")
            ->orWhere('NR_CPF', 'like', "%$search%")
            ->orderBy('CD_CIDADAO', 'desc')
            ->paginate(10);

        $cidadoes->appends(['search-input' => $search]);

        return view('cidadao', compact('cidadoes'));
    }
    public function storeCidadao(Request $request)
    {
        $request->validate([
            'NM_CIDADAO' => 'required|string|max:255',
            'NM_MAE' => 'required|string|max:255',
            'EMAIL' => 'nullable|string|max:255',
            'DT_NASCIMENTO' => 'required|date',
            'CEP' => 'nullable|string|max:8',
            'DS_CIDADE' => 'required|string|max:255',
            'DS_BAIRRO' => 'required|string|max:255',
            'DS_ENDERECO' => 'required|string|max:255',
            'NR_ENDERECO' => 'required|string|max:255',
            'DS_COMPLEMENTO' => 'nullable|string|max:255',
            'NR_IDENTIDADE' => 'nullable|string|max:10',
            'NR_CPF' => 'required|string|max:11',
            'NR_TELEFONE' => 'required|string|max:30',
            'ZONA_ELEITORAL' => 'nullable|string|max:11',
            'SECAO_ELEITORAL' => 'nullable|string|max:11',
        ]);

        Cidadao::create([
            'NM_CIDADAO' => strtoupper($request->input('NM_CIDADAO')),
            'NM_MAE' => strtoupper($request->input('NM_MAE')),
            'EMAIL' => strtoupper($request->input('EMAIL')),
            'DT_NASCIMENTO' => $request->input('DT_NASCIMENTO'),
            'CEP' => $request->input('CEP'),
            'DS_CIDADE' => strtoupper($request->input('DS_CIDADE')),
            'DS_BAIRRO' => strtoupper($request->input('DS_BAIRRO')),
            'DS_ENDERECO' => strtoupper($request->input('DS_ENDERECO')),
            'NR_ENDERECO' => $request->input('NR_ENDERECO'),
            'DS_COMPLEMENTO' => strtoupper($request->input('DS_COMPLEMENTO')),
            'NR_IDENTIDADE' => $request->input('NR_IDENTIDADE'),
            'NR_CPF' => $request->input('NR_CPF'),
            'NR_TELEFONE' => $request->input('NR_TELEFONE'),
            'ZONA_ELEITORAL' => $request->input('ZONA_ELEITORAL'),
            'SECAO_ELEITORAL' => $request->input('SECAO_ELEITORAL'),
            'ID_USUARIO' => auth()->id(),
        ]);

        return redirect()->route('cidadao')->with('success', 'Cadastrado com sucesso!');
    }

    public function updateCidadao(Request $request)
    {
        $request->validate([
            'NM_CIDADAO' => 'required|string|max:255',
            'NM_MAE' => 'required|string|max:255',
            'EMAIL' => 'nullable|string|max:255',
            'DT_NASCIMENTO' => 'required|date',
            'CEP' => 'nullable|string|max:8',
            'DS_CIDADE' => 'required|string|max:255',
            'DS_BAIRRO' => 'required|string|max:255',
            'DS_ENDERECO' => 'required|string|max:255',
            'NR_ENDERECO' => 'required|string|max:255',
            'DS_COMPLEMENTO' => 'nullable|string|max:255',
            'NR_IDENTIDADE' => 'nullable|string|max:10',
            'NR_CPF' => 'required|string|max:11',
            'NR_TELEFONE' => 'required|string|max:30',
            'ZONA_ELEITORAL' => 'nullable|string|max:11',
            'SECAO_ELEITORAL' => 'nullable|string|max:11',
        ]);


        $Cidadao = Cidadao::findOrFail($request->input('id'));

        $Cidadao->update([
            'NM_CIDADAO' => strtoupper($request->input('NM_CIDADAO')),
            'NM_MAE' => strtoupper($request->input('NM_MAE')),
            'EMAIL' => strtoupper($request->input('EMAIL')),
            'DT_NASCIMENTO' => $request->input('DT_NASCIMENTO'),
            'CEP' => $request->input('CEP'),
            'DS_CIDADE' => strtoupper($request->input('DS_CIDADE')),
            'DS_BAIRRO' => strtoupper($request->input('DS_BAIRRO')),
            'DS_ENDERECO' => strtoupper($request->input('DS_ENDERECO')),
            'NR_ENDERECO' => $request->input('NR_ENDERECO'),
            'DS_COMPLEMENTO' => strtoupper($request->input('DS_COMPLEMENTO')),
            'NR_IDENTIDADE' => $request->input('NR_IDENTIDADE'),
            'NR_CPF' => $request->input('NR_CPF'),
            'NR_TELEFONE' => $request->input('NR_TELEFONE'),
            'ZONA_ELEITORAL' => $request->input('ZONA_ELEITORAL'),
            'SECAO_ELEITORAL' => $request->input('SECAO_ELEITORAL'),
            'ID_USUARIO' => auth()->id(),
        ]);

        return redirect()->route('cidadao')->with('success', 'Cidadao atualizado com sucesso!');
    }

    public function deleteCidadao($CD_CIDADAO)
    {
        $destroyCidadao = Cidadao::findOrFail($CD_CIDADAO);
        $destroyCidadao->delete();

        return redirect()->route('cidadao')->with('success', 'Cidadão deletado com sucesso!');
    }

    public function getHistory($CD_CIDADAO)
    {
        $history = \DB::table('TB_REGISTRO')
            ->leftJoin('TB_AREA', 'TB_AREA.CD_AREA', '=', 'TB_REGISTRO.CD_AREA')
            ->leftJoin('TB_TIP_PED', 'TB_TIP_PED.CD_TIP_PED', '=', 'TB_REGISTRO.CD_TIP_PED')
            ->leftJoin('TB_SOLIC', 'TB_SOLIC.CD_SOLICITANTE', '=', 'TB_REGISTRO.CD_SOLICITACAO')
            ->select(
                'TB_REGISTRO.CD_REGISTRO',
                'TB_REGISTRO.DT_REGISTRO',
                'TB_REGISTRO.DS_DESCRICAO',
                'TB_REGISTRO.STATUS',
                'TB_AREA.DS_AREA',
                'TB_TIP_PED.DS_TIP_PED',
                'TB_SOLIC.NM_SOLICITANTE'
            )
            ->where('TB_REGISTRO.CD_CIDADAO', $CD_CIDADAO)
            ->orderBy('TB_REGISTRO.DT_REGISTRO', 'desc')
            ->get();

        return response()->json($history);
    }
}
