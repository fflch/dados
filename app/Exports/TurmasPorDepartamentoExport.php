<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Planilha com uma aba por departamento.
 *
 * @param array $turmasPorDepartamento ['FLH' => [turmas...], ...]
 */
class TurmasPorDepartamentoExport implements WithMultipleSheets
{
    public function __construct(protected array $turmasPorDepartamento) {}

    public function sheets(): array
    {
        $sheets = [];
        foreach ($this->turmasPorDepartamento as $sigla => $turmas) {
            $sheets[] = new TurmasSheetExport($turmas, $sigla);
        }
        return $sheets;
    }
}
