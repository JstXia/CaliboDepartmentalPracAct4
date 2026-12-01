<?php

namespace App\Http\Controllers;

use App\Exports\InspectionXlsxExport;
use App\Services\InspectionReportQuery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, InspectionReportQuery $reports): View
    {
        $inspections = $reports->build($request)->get();
        return view('reports.index', compact('inspections'));
    }
    public function pdf(Request $request, InspectionReportQuery $reports): Response
    {
        $inspections = $reports->build($request)->get();
        return Pdf::loadView('pdf.report', compact('inspections'))->setPaper('a4', 'landscape')->download('mural-inspection-report.pdf');
    }
    public function xlsx(Request $request, InspectionReportQuery $reports, InspectionXlsxExport $export): StreamedResponse
    {
        return $export->download($reports->build($request)->get());
    }
}
