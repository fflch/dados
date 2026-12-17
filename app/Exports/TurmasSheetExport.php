<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Uma aba com as turmas (versão tabela) de um departamento.
 */
class TurmasSheetExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected array $turmas,
        protected string $title
    ) {}

    public function array(): array
    {
        return array_map(fn ($turma) => [
            $turma['coddis'],
            $turma['codtur'],
            $turma['nomdis'],
            $turma['horario'],
            $turma['nompes'],
        ], array_values($this->turmas));
    }

    public function headings(): array
    {
        return ['Disciplina', 'Turma', 'Nome', 'Horário', 'Professor(a)'];
    }

    public function title(): string
    {
        // Excel limita o nome da aba a 31 caracteres
        return mb_substr($this->title, 0, 31);
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
