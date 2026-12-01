<?php

namespace App\Exports;

use App\Models\MuralInspection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InspectionXlsxExport
{
    public function download(iterable $inspections): StreamedResponse
    {
        return response()->streamDownload(function () use ($inspections): void {
            $book = new Spreadsheet();
            $sheet = $book->getActiveSheet();
            $sheet->fromArray(['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date', 'Condition', 'Affected Area (%)', 'Follow-up Priority'], null, 'A1');
            $row = 2;
            foreach ($inspections as $inspection) {
                /** @var MuralInspection $inspection */
                $sheet->fromArray([$inspection->mural_code, $inspection->mural_name, $inspection->site_type, $inspection->inspection_date->format('Y-m-d'), $inspection->condition, $inspection->affected_area_percent, $inspection->follow_up_priority], null, 'A'.$row++);
            }
            $sheet->getStyle('A1:G1')->getFont()->setBold(true);
            foreach (range('A', 'G') as $column) $sheet->getColumnDimension($column)->setAutoSize(true);
            (new Xlsx($book))->save('php://output');
            $book->disconnectWorksheets();
        }, 'mural-inspection-report.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
