<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Uspdev\Replicado\DB;
use App\Utils\ReplicadoTemp;
use App\Exports\TurmasSheetExport;
use App\Exports\TurmasPorDepartamentoExport;
use Maatwebsite\Excel\Facades\Excel;

class DisciplinaController extends Controller
{
    private array $semestres = [];

    public const DEPARTAMENTOS = [
        'flg' => 'Departamento de Geografia',
        'flh' => 'Departamento de História',
        'flo' => 'Departamento de Letras Orientais',
        'flt' => 'Departamento de Teoria Literária e Literatura Comparada',
        'flc' => 'Departamento de Letras Clássicas e Vernáculas',
        'fll' => 'Departamento de Linguística',
        'flm' => 'Departamento de Letras Modernas',
        'fsl' => 'Departamento de Sociologia',
        'fla' => 'Departamento de Antropologia',
        'flp' => 'Departamento de Ciência Política',
        'flf' => 'Departamento de Filosofia',
    ];

    public function __construct()
    {
        $semestre = (date("m") > 6 ? 2 : 1);
        $ano = date("Y");
        $this->semestres[] = $ano.$semestre;
        //$this->semestres[] = $semestre == 2 ? ($ano).'1': ($ano-1).'2'; //semestre anterior
        $this->semestres[] = $semestre == 2 ? ($ano+1).'1': ($ano).'2'; //próximo semestre
    }
    public function turmas(){
        return view('disciplinas.turmas', [
            'departamentos' => self::DEPARTAMENTOS,
            'semestres' => $this->semestres,
        ]);
    }

    private function semestreAtual(): string
    {
        return date("Y") . (date("m") > 6 ? 2 : 1);
    }

    /** Valida o semestre vindo da query string (ex: 20261) */
    private function semestreRequest(Request $request): string
    {
        $request->validate([
            'semestre' => 'nullable|digits:5'
        ]);
        return $request->semestre ?: $this->semestreAtual();
    }

    private function validaPrefix($prefix): void
    {
        if (!preg_match("/^[a-z]{3}$/", $prefix)) {
            abort(403,"parâmetro inválido");
        }
    }

    /** Versão concatenada: uma linha por turma */
    private function linhasConcatenadas(array $turmas): string
    {
        $linhas = [];
        foreach ($turmas as $turma) {
            $linhas[] = "{$turma['coddis']}{$turma['codtur']}:"
                . "'{$turma['coddis']} - {$turma['nomdis']} - Turma {$turma['codtur']}"
                . " ({$turma['horario']}) - Prof. {$turma['nompes']}'";
        }
        return implode("\n", $linhas);
    }

    private function downloadTexto(string $conteudo, string $arquivo)
    {
        return response($conteudo, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$arquivo}\"",
        ]);
    }

    /** XLSX (versão tabela) de um departamento */
    public function xlsx($prefix, Request $request)
    {
        $this->validaPrefix($prefix);
        $semestre = $this->semestreRequest($request);
        $turmas = $this->formataTurmas(ReplicadoTemp::turmasCompleto($prefix, $semestre));

        return Excel::download(
            new TurmasSheetExport($turmas, strtoupper($prefix) . " {$semestre}"),
            "turmas_{$prefix}_{$semestre}.xlsx"
        );
    }

    /** TXT (versão concatenada) de um departamento */
    public function txt($prefix, Request $request)
    {
        $this->validaPrefix($prefix);
        $semestre = $this->semestreRequest($request);
        $turmas = $this->formataTurmas(ReplicadoTemp::turmasCompleto($prefix, $semestre));

        return $this->downloadTexto(
            $this->linhasConcatenadas($turmas) . "\n",
            "turmas_{$prefix}_{$semestre}.txt"
        );
    }

    /** XLSX com uma aba por departamento */
    public function xlsxTodos(Request $request)
    {
        $semestre = $this->semestreRequest($request);
        $porDepartamento = [];
        foreach (array_keys(self::DEPARTAMENTOS) as $prefix) {
            $porDepartamento[strtoupper($prefix)] =
                $this->formataTurmas(ReplicadoTemp::turmasCompleto($prefix, $semestre));
        }

        return Excel::download(
            new TurmasPorDepartamentoExport($porDepartamento),
            "turmas_departamentos_{$semestre}.xlsx"
        );
    }

    /** TXT (versão concatenada) de todos os departamentos */
    public function txtTodos(Request $request)
    {
        $semestre = $this->semestreRequest($request);
        $blocos = [];
        foreach (self::DEPARTAMENTOS as $prefix => $nome) {
            $turmas = $this->formataTurmas(ReplicadoTemp::turmasCompleto($prefix, $semestre));
            $blocos[] = "# " . strtoupper($prefix) . " - {$nome}\n" . $this->linhasConcatenadas($turmas);
        }

        return $this->downloadTexto(
            implode("\n\n", $blocos) . "\n",
            "turmas_departamentos_{$semestre}.txt"
        );
    }
    private function formataTurmas($turmas){
        //comparar os horários para ordenar
        $compdia = function (string $data1, string $data2){
            $diasSemana = [
                'seg' => 1,  // Segunda-feira
                'ter' => 2,  // Terça-feira
                'qua' => 3,  // Quarta-feira
                'qui' => 4,  // Quinta-feira
                'sex' => 5,  // Sexta-feira
                'sab' => 6,  // Sábado
                'dom' => 7   // Domingo
            ];

            // Extrai as 3 primeiras letras do dia da semana de cada data
            $dia1 = substr($data1, 0, 3);
            $dia2 = substr($data2, 0, 3);

            // Obtém os números dos dias da semana
            $numeroDia1 = $diasSemana[$dia1] ?? null;
            $numeroDia2 = $diasSemana[$dia2] ?? null;

            // Verifica se os dias são válidos
            if ($numeroDia1 === null || $numeroDia2 === null) {
                return 0; // Se não forem válidos, assume como iguais
            }

            // Compara os números dos dias da semana
            if ($numeroDia1 == $numeroDia2) {
                return 0;
            }
            return ($numeroDia1 < $numeroDia2) ? -1 : 1;
        };

        foreach ($turmas as &$turma) {
            //ordena os docentes e coloca em uma unica string
            sort($turma['nompes']);
            $turma['nompes'] = implode(', ', $turma['nompes']);

            //ordena os horarios e coloca em uma unica string
            if (count($turma['horario'])==1 && substr($turma['horario'][0],0,2) == "- ") {
                $turma['horario'] = [];
            }
            usort($turma['horario'],$compdia);
            $turma['horario'] = implode(', ', $turma['horario']);
        }
        return $turmas;
    }
    public function prefix($prefix,Request $request){

        $this->validaPrefix($prefix);
        $semestre = $this->semestreRequest($request);
        $turmas = ReplicadoTemp::turmasCompleto($prefix, $semestre);

        return view('disciplinas.turma',[
            'semestres' => $this->semestres,
            'semestre' => $semestre,
            'prefix' => $prefix,
            'turmas' => $this->formataTurmas($turmas),
        ]);
    }

    public function concatenate($prefix,$semestre){


        //validar parâmetro
        if (!preg_match("/[a-z][a-z][a-z]/", $prefix) || !is_numeric($semestre)) {
            abort(403,"parâmetro inválido");
        }
        $turmas = ReplicadoTemp::turmasCompleto($prefix,$semestre);

        return view('disciplinas.concatenate',[
            'prefix' => $prefix,
            'turmas' => $this->formataTurmas($turmas),
        ]);
    }
}