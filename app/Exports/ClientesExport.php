<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ClientesExport implements FromArray, ShouldAutoSize, WithEvents
{
    private const HEADER_ROW = 4;

    public function __construct(
        private Collection $clientes,
        private string $generadoPor,
    ) {}

    public function array(): array
    {
        $rows = [];

        $rows[] = ['WATTSOLAR — Reporte de Clientes'];
        $rows[] = [$this->clientes->count() . ' clientes · Generado el ' . now()->format('d/m/Y H:i') . ' por ' . $this->generadoPor];
        $rows[] = [];

        $rows[] = ['#', 'Nombre', 'Tipo', 'Ciudad', 'Contratos', 'Valor total (Bs)', 'Cobrado (Bs)', 'Estado'];

        $totalValor = 0;
        $totalCobrado = 0;
        $totalContratos = 0;

        foreach ($this->clientes as $i => $cl) {
            $valor = (float) $cl->contratos->sum('valor');
            $cobrado = (float) $cl->contratos->sum('pagado');
            $totalValor += $valor;
            $totalCobrado += $cobrado;
            $totalContratos += $cl->contratos_count;

            $rows[] = [
                $i + 1,
                $cl->nombre_completo,
                $cl->tipo_label,
                $cl->ciudad ?? '—',
                $cl->contratos_count,
                $valor,
                $cobrado,
                $cl->activo ? 'Activo' : 'Inactivo',
            ];
        }

        $rows[] = [null, null, null, 'TOTAL', $totalContratos, $totalValor, $totalCobrado, null];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'H';

                $sheet->mergeCells('A1:H1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0C1A2E');
                $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension(1)->setRowHeight(28);

                $sheet->mergeCells('A2:H2');
                $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('6B7280');
                $sheet->getRowDimension(2)->setRowHeight(18);

                $headerRange = 'A' . self::HEADER_ROW . ':' . $lastCol . self::HEADER_ROW;
                $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
                $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1A4FA3');
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension(self::HEADER_ROW)->setRowHeight(20);

                $dataStart = self::HEADER_ROW + 1;
                $dataRange = 'A' . $dataStart . ':' . $lastCol . $lastRow;
                $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E5E7EB');

                $sheet->getStyle('F' . $dataStart . ':G' . $lastRow)->getNumberFormat()->setFormatCode('#,##0.00');

                for ($r = $dataStart; $r < $lastRow; $r++) {
                    if (($r - $dataStart) % 2 === 1) {
                        $sheet->getStyle('A' . $r . ':' . $lastCol . $r)->getFill()
                            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F9FAFB');
                    }
                }

                $sheet->mergeCells('A' . $lastRow . ':C' . $lastRow);
                $sheet->getStyle('A' . $lastRow . ':' . $lastCol . $lastRow)->getFont()->setBold(true);
                $sheet->getStyle('A' . $lastRow . ':' . $lastCol . $lastRow)->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EFF6FF');
                $sheet->getStyle('D' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->freezePane('A' . $dataStart);
                $sheet->setSelectedCell('A1');
            },
        ];
    }
}
