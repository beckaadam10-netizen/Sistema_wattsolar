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

class ContratosExport implements FromArray, ShouldAutoSize, WithEvents
{
    private const COLS = 10; // A..J
    private const HEADER_ROW = 4;

    public function __construct(
        private Collection $contratos,
        private float $valTotal,
        private float $valPagado,
        private array $filtros,
        private string $generadoPor,
    ) {}

    public function array(): array
    {
        $rows = [];

        $rows[] = ['WATTSOLAR — Reporte de Contratos'];
        $sub = $this->contratos->count() . ' contratos · Generado el ' . now()->format('d/m/Y H:i') . ' por ' . $this->generadoPor;
        if (count($this->filtros)) {
            $sub .= ' · Filtros: ' . implode(' | ', $this->filtros);
        }
        $rows[] = [$sub];
        $rows[] = [];

        $rows[] = ['#', 'N° Contrato', 'Cliente', 'Ingeniero', 'Tipo', 'Estado', 'Inicio', 'Valor (Bs)', 'Cobrado (Bs)', '% Cobrado'];

        foreach ($this->contratos as $i => $c) {
            $rows[] = [
                $i + 1,
                $c->numero,
                $c->cliente?->nombre_completo ?? '—',
                $c->ingeniero?->nombre_completo ?? '—',
                $c->tipo_label,
                $c->estado_label,
                $c->inicio?->format('d/m/Y') ?? '—',
                (float) $c->valor,
                (float) $c->pagado,
                $c->pct_cobrado / 100,
            ];
        }

        $rows[] = [
            null, null, null, null, null, null, 'TOTAL',
            (float) $this->valTotal,
            (float) $this->valPagado,
            $this->valTotal > 0 ? round($this->valPagado / $this->valTotal, 4) : 0,
        ];

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = 'J';

                // Title
                $sheet->mergeCells('A1:J1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0C1A2E');
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension(1)->setRowHeight(28);

                // Subtitle
                $sheet->mergeCells('A2:J2');
                $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('6B7280');
                $sheet->getRowDimension(2)->setRowHeight(18);

                // Header row
                $headerRange = 'A' . self::HEADER_ROW . ':' . $lastCol . self::HEADER_ROW;
                $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
                $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1A4FA3');
                $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getRowDimension(self::HEADER_ROW)->setRowHeight(20);

                // Data borders
                $dataStart = self::HEADER_ROW + 1;
                $dataRange = 'A' . $dataStart . ':' . $lastCol . $lastRow;
                $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('E5E7EB');

                // Currency + percent formats
                $sheet->getStyle('H' . $dataStart . ':I' . $lastRow)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('J' . $dataStart . ':J' . $lastRow)->getNumberFormat()->setFormatCode('0.0%');

                // Zebra striping
                for ($r = $dataStart; $r < $lastRow; $r++) {
                    if (($r - $dataStart) % 2 === 1) {
                        $sheet->getStyle('A' . $r . ':' . $lastCol . $r)->getFill()
                            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F9FAFB');
                    }
                }

                // Total row
                $sheet->mergeCells('A' . $lastRow . ':G' . $lastRow);
                $sheet->getStyle('A' . $lastRow . ':' . $lastCol . $lastRow)->getFont()->setBold(true);
                $sheet->getStyle('A' . $lastRow . ':' . $lastCol . $lastRow)->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EFF6FF');
                $sheet->getStyle('G' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->freezePane('A' . $dataStart);
                $sheet->setSelectedCell('A1');
            },
        ];
    }
}
