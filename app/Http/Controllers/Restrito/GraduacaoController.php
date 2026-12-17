<?php

namespace App\Http\Controllers\Restrito;

use App\Exports\DadosExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use App\Utils\Util;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Excel;


class GraduacaoController extends Controller
{
    public function index(){
        Gate::authorize('admin');
        return view('restrito.graduacao', ['cursos' => Util::cursos]);
    
    }

    function evasao(Excel $excel, Request $request){
        Gate::authorize('admin');
        $request->validate(
            [
                'inievs' =>  'required|integer',
                'fimevs' =>  'required|integer',
                'curso'  =>  'required|integer',
            ]
        );

        $inievs = $request->inievs;
        $fimevs = $request->fimevs;
        $curso = $request->curso;

       $encerramento = Util::query('contagem_encerramento_graduacao',[
            '__dtaini__' => $inievs,
            '__dtafim__' => $fimevs,
            '__curso__' => $curso,
        ]);
        
        $conclusao = Util::query('contagem_conclusao_graduacao',[
            '__dtaini__' => $inievs,
            '__dtafim__' => $fimevs,
            '__curso__' => $curso,
        ]);

        $conclusao = array_column($conclusao, null, 'codhab');
        $encerramento = array_column($encerramento, null, 'codhab');


        $conclusao = array_map(function ($row) use ($encerramento) {
            $row['encerramento'] = $encerramento[$row['codhab']]['qtd']; 
            $row['evasao'] = $encerramento[$row['codhab']]['qtd']-$row['qtd']; 
            return $row;
            },$conclusao);

        //Log::alert($conclusao);
        
        $export = new DadosExport([$conclusao],
        [
            'codígo da habilitação',
            'Nome da habilitação',
            'Período',
            'Conclusão',
            'Encerramento',
            'Evasão',
        ]);
        
        return $excel->download($export, 'evasao.xlsx');
    }
}
