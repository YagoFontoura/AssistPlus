<?php

namespace App\Http\Controllers;

use App\Models\Cidadao;
use App\Models\Area;
use App\Models\OrderType;
use App\Models\Solicitante;
use App\Models\Solicitacao;
use App\Models\ItRegistro;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use DB;

class ReportSolicitacaoController extends Controller
{
    public function index()
    {
        $areas = $this->getArea();
        $tipos_pedidos = $this->getOrderTypes();
        return view('Report.solicitacao.relatorio-solicitacoes', compact('areas', 'tipos_pedidos'));
    }

    public function generateReport(Request $request)
    {
        ini_set('memory_limit', '512M'); // Temporário para evitar limites de memória

        $query = DB::table("TB_REGISTRO")
            ->leftJoin("TB_AREA", "TB_AREA.CD_AREA", "=", "TB_REGISTRO.CD_AREA")
            ->leftJoin("TB_CIDADAO", "TB_CIDADAO.CD_CIDADAO", "=", "TB_REGISTRO.CD_CIDADAO")
            ->leftJoin("TB_SOLIC", "TB_SOLIC.CD_SOLICITANTE", "=", "TB_REGISTRO.CD_SOLICITACAO")
            ->leftJoin("TB_TIP_PED", "TB_TIP_PED.CD_TIP_PED", "=", "TB_REGISTRO.CD_TIP_PED")
            ->select(
                'TB_REGISTRO.CD_REGISTRO',
                'TB_AREA.CD_AREA',
                'TB_CIDADAO.NR_TELEFONE',
                DB::raw('UPPER(TB_CIDADAO.NM_CIDADAO) AS NM_CIDADAO'),
                'TB_REGISTRO.DT_REGISTRO',
                DB::raw('UPPER(TB_SOLIC.NM_SOLICITANTE) AS NM_SOLICITANTE'),
                DB::raw('UPPER(TB_AREA.DS_AREA) AS DS_AREA'),
                DB::raw('UPPER(TB_TIP_PED.DS_TIP_PED) AS DS_TIP_PED'),
                'TB_REGISTRO.STATUS'
            )
            ->orderBy('TB_REGISTRO.CD_REGISTRO', 'asc'); // Adicione a cláusula orderBy aqui

        if ($request->filled('CD_AREA')) {
            $query->where('TB_AREA.CD_AREA', $request->CD_AREA);
        }
        if ($request->filled('CD_TIP_PED')) {
            $query->where('TB_TIP_PED.CD_TIP_PED', $request->CD_TIP_PED);
        }

        if ($request->filled('status')) {
            $query->where('TB_REGISTRO.STATUS', $request->status);
        }

        if ($request->filled('data_inicio') && $request->filled('data_fim')) {
            $dataInicio = Carbon::createFromFormat('d/m/Y', $request->data_inicio)->startOfDay();
            $dataFim = Carbon::createFromFormat('d/m/Y', $request->data_fim)->endOfDay();

            $query->whereBetween('TB_REGISTRO.DT_REGISTRO', [$dataInicio, $dataFim]);
        }

        $solicitacoes = [];
        $query->chunk(1000, function ($chunk) use (&$solicitacoes) {
            foreach ($chunk as $item) {
                $solicitacoes[] = $item;
            }
        });

        $pdf = PDF::loadView('Report.solicitacao.viewRelatorio_Solicitacao', compact('solicitacoes'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('relatorio_solicitacoes.pdf');
    }


    private function getArea()
    {
        $area = Area::all();
        return $area;
    }

    private function getOrderTypes()
    {
        $tipos_pedidos = OrderType::all();
        return $tipos_pedidos;
    }
}
