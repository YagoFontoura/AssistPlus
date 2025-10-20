<?php

namespace App\Http\Controllers;

use http\Env\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cidadao;
use App\Models\Area;
use App\Models\OrderType;
use App\Models\Solicitante;
use App\Models\Solicitacao;
use App\Models\ItRegistro;
use Illuminate\Validation\ValidationException;

class solicitacoesController extends Controller
{
    public function index()
    {
        $solicitacoes = $this->getSolicitacoes();
        $cidadoes = $this->getCidadoes();
        $areas = $this->getArea();
        $order_type = $this->getOrderType();
        $solicitantes = $this->Solicitante();

        return view('solicitacoes', compact('solicitacoes', 'cidadoes', 'areas', 'order_type', 'solicitantes'));
    }

    public function searchSolicitacao(Request $request)
    {
        $cidadoes = $this->getCidadoes();
        $areas = $this->getArea();
        $order_type = $this->getOrderType();
        $solicitantes = $this->Solicitante();

        $search = $request->input('search-input');

        $solicitacoes = DB::table("TB_REGISTRO")
            ->leftJoin("TB_AREA", "TB_AREA.CD_AREA", "=", "TB_REGISTRO.CD_AREA")
            ->leftJoin("TB_CIDADAO", "TB_CIDADAO.CD_CIDADAO", "=", "TB_REGISTRO.CD_CIDADAO")
            ->leftJoin("TB_SOLIC", "TB_SOLIC.CD_SOLICITANTE", "=", "TB_REGISTRO.CD_SOLICITACAO")
            ->leftJoin("TB_TIP_PED", "TB_TIP_PED.CD_TIP_PED", "=", "TB_REGISTRO.CD_TIP_PED")
            ->leftJoin(
                DB::raw("(SELECT CD_REGISTRO, STATUS AS ULTIMO_STATUS,
                          CASE STATUS
                              WHEN 'S' THEN 'SOLICITADO'
                              WHEN 'A' THEN 'AGUARDANDO'
                              WHEN 'G' THEN 'AGENDADO'
                              WHEN 'T' THEN 'ATENDIDO'
                              WHEN 'C' THEN 'CANCELADO'
                              WHEN 'N' THEN 'NÃO ATENDIDO'
                              ELSE 'DESCONHECIDO'
                          END AS ULTIMO_STATUS_DESCRICAO
                          FROM TB_ITREGISTRO t1
                          WHERE DT_ITREGISTRO = (
                              SELECT MAX(DT_ITREGISTRO)
                              FROM TB_ITREGISTRO t2
                              WHERE t1.CD_REGISTRO = t2.CD_REGISTRO
                          )) as ultimo_it"),
                "ultimo_it.CD_REGISTRO",
                "=",
                "TB_REGISTRO.CD_REGISTRO"
            )
            ->select(
                'TB_REGISTRO.CD_REGISTRO',
                DB::raw('UPPER(TB_CIDADAO.NM_CIDADAO) AS NM_CIDADAO'),
                'TB_REGISTRO.DT_REGISTRO',
                DB::raw('UPPER(TB_SOLIC.NM_SOLICITANTE) AS NM_SOLICITANTE'),
                DB::raw('UPPER(TB_AREA.DS_AREA) AS DS_AREA'),
                DB::raw('UPPER(TB_TIP_PED.DS_TIP_PED) AS DS_TIP_PED'),
                'TB_REGISTRO.STATUS as STATUS_REGISTRO',
                DB::raw("CASE TB_REGISTRO.STATUS
                    WHEN 'S' THEN 'SOLICITADO'
                    WHEN 'A' THEN 'AGUARDANDO'
                    WHEN 'G' THEN 'AGENDADO'
                    WHEN 'T' THEN 'ATENDIDO'
                    WHEN 'C' THEN 'CANCELADO'
                    WHEN 'N' THEN 'NÃO ATENDIDO'
                    ELSE 'DESCONHECIDO'
                END AS STATUS_REGISTRO_DESCRICAO"),
                'ultimo_it.ULTIMO_STATUS',
                'ultimo_it.ULTIMO_STATUS_DESCRICAO'
            )
            ->when($search, function ($query, $search) {
                $query->where('TB_REGISTRO.CD_REGISTRO', 'like', "%$search%")
                    ->orWhere(DB::raw('UPPER(TB_CIDADAO.NM_CIDADAO)'), 'like', "%" . strtoupper($search) . "%")
                    ->orWhere(DB::raw('UPPER(TB_SOLIC.NM_SOLICITANTE)'), 'like', "%" . strtoupper($search) . "%");
            })
            ->get();


        return view('solicitacoes', compact('solicitacoes', 'cidadoes', 'areas', 'order_type', 'solicitantes'));
    }
    private function getSolicitacoes()
    {
        $solicitacoes = DB::table("TB_REGISTRO")
            ->leftJoin("TB_AREA", "TB_AREA.CD_AREA", "=", "TB_REGISTRO.CD_AREA")
            ->leftJoin("TB_CIDADAO", "TB_CIDADAO.CD_CIDADAO", "=", "TB_REGISTRO.CD_CIDADAO")
            ->leftJoin("TB_SOLIC", "TB_SOLIC.CD_SOLICITANTE", "=", "TB_REGISTRO.CD_SOLICITACAO")
            ->leftJoin("TB_TIP_PED", "TB_TIP_PED.CD_TIP_PED", "=", "TB_REGISTRO.CD_TIP_PED")
            ->leftJoin(
                DB::raw("(SELECT CD_REGISTRO, STATUS AS ULTIMO_STATUS,
                          CASE STATUS
                              WHEN 'S' THEN 'SOLICITADO'
                              WHEN 'A' THEN 'AGUARDANDO'
                              WHEN 'G' THEN 'AGENDADO'
                              WHEN 'T' THEN 'ATENDIDO'
                              WHEN 'C' THEN 'CANCELADO'
                              WHEN 'N' THEN 'NÃO ATENDIDO'
                              ELSE 'DESCONHECIDO'
                          END AS ULTIMO_STATUS_DESCRICAO
                          FROM TB_ITREGISTRO t1
                          WHERE DT_ITREGISTRO = (
                              SELECT MAX(DT_ITREGISTRO)
                              FROM TB_ITREGISTRO t2
                              WHERE t1.CD_REGISTRO = t2.CD_REGISTRO
                          )) as ultimo_it"),
                "ultimo_it.CD_REGISTRO",
                "=",
                "TB_REGISTRO.CD_REGISTRO"
            )
            ->select(
                'TB_REGISTRO.CD_REGISTRO',
                DB::raw('UPPER(TB_CIDADAO.NM_CIDADAO) AS NM_CIDADAO'),
                'TB_REGISTRO.DT_REGISTRO',
                DB::raw('UPPER(TB_SOLIC.NM_SOLICITANTE) AS NM_SOLICITANTE'),
                DB::raw('UPPER(TB_AREA.DS_AREA) AS DS_AREA'),
                DB::raw('UPPER(TB_TIP_PED.DS_TIP_PED) AS DS_TIP_PED'),
                'TB_REGISTRO.STATUS as STATUS_REGISTRO',
                DB::raw("CASE TB_REGISTRO.STATUS
                    WHEN 'S' THEN 'SOLICITADO'
                    WHEN 'A' THEN 'AGUARDANDO'
                    WHEN 'G' THEN 'AGENDADO'
                    WHEN 'T' THEN 'ATENDIDO'
                    WHEN 'C' THEN 'CANCELADO'
                    WHEN 'N' THEN 'NÃO ATENDIDO'
                    ELSE 'DESCONHECIDO'
                END AS STATUS_REGISTRO_DESCRICAO"),
                'ultimo_it.ULTIMO_STATUS',
                'ultimo_it.ULTIMO_STATUS_DESCRICAO'
            )
            ->whereNotIn('TB_REGISTRO.STATUS', ['C', 'T'])
            ->get();
        return $solicitacoes;
    }
    private function getCidadoes()
    {
        $cidadoes = Cidadao::selectRaw('CD_CIDADAO, UPPER(NM_CIDADAO) AS NM_CIDADAO')
            ->orderBy('NM_CIDADAO', 'asc')
            ->get();
        return $cidadoes;
    }
    private function getArea()
    {
        $area = Area::all();
        return $area;
    }
    private function getOrderType()
    {
        $order_type = OrderType::all();
        return $order_type;
    }
    private function Solicitante()
    {
        $solicitante = Solicitante::all();
        return $solicitante;
    }

    public function consultaSolicitacao($CD_REGISTRO)
    {

        $cidadoes = $this->getCidadoes();
        $areas = $this->getArea();
        $order_type = $this->getOrderType();
        $solicitantes = $this->Solicitante();

        $solicitacao = DB::table("TB_REGISTRO")
            ->leftJoin("TB_AREA", "TB_AREA.CD_AREA", "=", "TB_REGISTRO.CD_AREA")
            ->leftJoin("TB_CIDADAO", "TB_CIDADAO.CD_CIDADAO", "=", "TB_REGISTRO.CD_CIDADAO")
            ->leftJoin("TB_SOLIC", "TB_SOLIC.CD_SOLICITANTE", "=", "TB_REGISTRO.CD_SOLICITACAO")
            ->leftJoin("TB_TIP_PED", "TB_TIP_PED.CD_TIP_PED", "=", "TB_REGISTRO.CD_TIP_PED")
            ->select(
                'TB_REGISTRO.CD_REGISTRO AS CD_REGISTRO',
                DB::raw('UPPER(TB_CIDADAO.NM_CIDADAO) AS NM_CIDADAO'),
                'TB_CIDADAO.NR_TELEFONE',
                'TB_REGISTRO.DT_REGISTRO',
                DB::raw('UPPER(TB_SOLIC.NM_SOLICITANTE) AS NM_SOLICITANTE'),
                DB::raw('UPPER(TB_AREA.DS_AREA) AS DS_AREA'),
                DB::raw('UPPER(TB_TIP_PED.DS_TIP_PED) AS DS_TIP_PED')
            )
            ->where('TB_REGISTRO.CD_REGISTRO', '=', $CD_REGISTRO)
            ->first();
        // ->whereNotIn('TB_REGISTRO.STATUS', ['C', 'T'])

        if (!$solicitacao) {
            return response()->json(['message' => 'Registro não encontrado'], 404);
        }

        $historico = DB::table("TB_ITREGISTRO")
            ->leftJoin("users", "users.id", "=", "TB_ITREGISTRO.ID_USUARIO")
            ->select(
                'TB_ITREGISTRO.CD_ITREGISTRO',
                'TB_ITREGISTRO.DT_ITREGISTRO',
                'TB_ITREGISTRO.HISTORICO',
                'TB_ITREGISTRO.CD_REGISTRO',
                'TB_ITREGISTRO.STATUS',
                'users.name AS NAME',
                DB::raw("
            CASE TB_ITREGISTRO.STATUS
                WHEN 'S' THEN 'SOLICITADO'
                WHEN 'A' THEN 'AGUARDANDO'
                WHEN 'G' THEN 'AGENDADO'
                WHEN 'T' THEN 'ATENDIDO'
                WHEN 'C' THEN 'CANCELADO'
                WHEN 'N' THEN 'NÃO ATENDIDO'
                ELSE 'DESCONHECIDO'
            END AS STATUS_DESCRICAO
        ")
            )
            ->where('TB_ITREGISTRO.CD_REGISTRO', '=', $CD_REGISTRO)
            ->get();


        return view('solicitacao_consulta', compact('solicitacao', 'historico', 'cidadoes', 'solicitantes', 'areas', 'order_type'));
    }



    public function storeSolicitacao(Request $request)
    {
        try {
            $request->validate([
                'CD_CIDADAO' => 'required|string|max:30',
                'CD_SOLICITANTE' => 'required|string|max:30',
                'CD_AREA' => 'required|string|max:30',
                'CD_TIP_PED' => 'required|string|max:30',
                'DS_DESCRICAO' => 'required|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            return response()->json(['errors' => $errors], 422);
        }

        DB::beginTransaction();

        try {
            $solicitacao = Solicitacao::create([
                'CD_CIDADAO' => $request->input('CD_CIDADAO'),
                'CD_SOLICITACAO' => $request->input('CD_SOLICITANTE'),
                'CD_AREA' => $request->input('CD_AREA'),
                'CD_TIP_PED' => $request->input('CD_TIP_PED'),
                'DS_DESCRICAO' => $request->input('DS_DESCRICAO'),
                'ID_USUARIO' => auth()->id(),
                'DT_REGISTRO' => Carbon::now(),
                'STATUS' => 'S',
            ]);
            $ID_REGISTRO = $solicitacao->CD_REGISTRO;
            ItRegistro::create([
                'CD_REGISTRO' => $ID_REGISTRO,
                'HISTORICO' => $request->input('DS_DESCRICAO'),
                'ID_USUARIO' => auth()->id(),
                'STATUS' => 'S',
                'DT_ITREGISTRO' => Carbon::now(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Status inserido com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', 'Ocorreu um erro ao salvar a solicitação.');
        }
    }
    public function storeITSolicitacao(Request $request)
    {
        $validated = $request->validate([
            'ID_REGISTRO' => 'required|string|max:30',
            'IT_HISTORICO' => 'required|string|max:500',
            'IT_DATE' => 'required|string|max:500',
            'IT_HOUR' => 'required|string|max:500',
            'IT_STATUS' => 'required|string|max:30',
        ]);

        try {
            $datetime = Carbon::createFromFormat('d/m/Y H:i', $request->input('IT_DATE') . ' ' . $request->input('IT_HOUR'))
                ->format('Y-m-d H:i:s');

            DB::beginTransaction();

            ItRegistro::create([
                'CD_REGISTRO' => $request->input('ID_REGISTRO'),
                'HISTORICO' => $request->input('IT_HISTORICO'),
                'ID_USUARIO' => auth()->id(),
                'STATUS' => $request->input('IT_STATUS'),
                'DT_ITREGISTRO' => $datetime,
            ]);

            if (in_array($request->input('IT_STATUS'), ['C', 'T'])) {
                DB::table('TB_REGISTRO')
                    ->where('CD_REGISTRO', $request->input('ID_REGISTRO'))
                    ->update(['STATUS' => $request->input('IT_STATUS')]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Registro salvo com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erro ao salvar o registro: ' . $e->getMessage());
        }
    }


    public function updateSolicitacao(Request $request)
    {
        $request->validate(['id' => 'required|string|max:255']);

        $solicitante = Solicitante::findOrFail($id);

        $solicitante->update([
            'nome' => $request->input('name'),
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function deleteSolicitacao($CD_REGISTRO)
    {
        $solicitacao = Solicitacao::findOrFail($CD_REGISTRO);

        $solicitacao->itens()->delete(); // Apaga primeiro os registros de ItRegistro
        $solicitacao->delete(); // Agora apaga a solicitação

        return redirect()->back()->with('success', 'Solicitação excluída com sucesso!');
    }
    public function itdestroy($id)
    {
        // Lógica para excluir o registro
        // Exemplo:
        DB::table('TB_ITREGISTRO')->where('CD_ITREGISTRO', $id)->delete();

        return redirect()->back()->with('success', 'Registro excluído com sucesso!');
    }

    public function itupdate(Request $request, $id)
    {
        // Validação dos dados
        $request->validate([
            'IT_HISTORICO' => 'required',
            'IT_DATE' => 'required',
            'IT_HOUR' => 'required',
            'IT_STATUS' => 'required'
        ]);

        // Convertendo a data e hora para o formato correto
        $dateTime = Carbon::createFromFormat('d/m/Y H:i', $request->IT_DATE . ' ' . $request->IT_HOUR);

        // Atualizando o registro
        DB::table('TB_ITREGISTRO')
            ->where('CD_ITREGISTRO', $id)
            ->update([
                'HISTORICO' => $request->IT_HISTORICO,
                'DT_ITREGISTRO' => $dateTime,
                'STATUS' => $request->IT_STATUS
            ]);

        return redirect()->back()->with('success', 'Registro atualizado com sucesso!');
    }
}
