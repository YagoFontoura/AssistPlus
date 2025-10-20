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

class ReportCidadaoController extends Controller
{
    public function index()
    {
        $cidadaos = $this->getBairros();
        return view('Report.cidadao.relatorio-cidadao', compact('cidadaos'));
    }

    public function generateReport(Request $request)
    {
        $query = Cidadao::query();

        if ($request->filled('CD_BAIRRO') && $request->CD_BAIRRO !== 'TODOS') {
            $query->where('DS_BAIRRO', 'LIKE', "%{$request->CD_BAIRRO}%");
        }

        $cidadaos = $query->orderBy('DS_BAIRRO', 'ASC')->get();

        $pdf = PDF::loadView('Report.cidadao.viewRelatorio_cidadao', compact('cidadaos'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('relatorio_cidadao.pdf');
    }






    private function getBairros()
    {
        return DB::table('TB_CIDADAO')
            ->select(DB::raw('DISTINCT DS_BAIRRO'))
            ->get();
    }
    public function getAniversariantesPorMes($mes)
    {
        return DB::table('TB_CIDADAO')
            ->select('NM_CIDADAO', DB::raw("DATE_FORMAT(DT_NASCIMENTO, '%d/%m') as aniversario"))
            ->whereMonth('DT_NASCIMENTO', $mes)
            ->orderByRaw('DAY(DT_NASCIMENTO)')
            ->get();
    }

    public function reportAniversariante()
    {
        Carbon::setLocale('pt_BR');
        $mesAtual = now()->month;
        $aniversariantes = $this->getAniversariantesPorMes($mesAtual);
        $mesNome = now()->translatedFormat('F');

        $pdf = PDF::loadView('Report.cidadao.viewRelatorio_aniversariante', [

            'mes' => $mesNome,
            'aniversariantes' => $aniversariantes,
        ]);

        return $pdf->download('relatorio_cidadao.pdf');
    }
}
