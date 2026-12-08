<?php

namespace App\Http\Controllers;

use App\Exports\ProductionReportExport;
use App\Models\Downtime;
use App\Models\ProductionLine;
use App\Models\ProductionPlan;
use App\Models\Shift;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function getFilteredData(Request $request): array
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $lineId = $request->input('production_line_id');
        $shiftId = $request->input('shift_id');

        $query = ProductionPlan::with(['productionLine', 'machine', 'product', 'shift', 'outputs'])
            ->whereBetween('plan_date', [$startDate, $endDate]);

        if ($lineId) {
            $query->where('production_line_id', $lineId);
        }
        if ($shiftId) {
            $query->where('shift_id', $shiftId);
        }

        $plans = $query->orderBy('plan_date', 'desc')->get();

        $downtimeMinutes = Downtime::whereBetween('downtime_date', [$startDate, $endDate])
            ->when($lineId, fn($q) => $q->where('production_line_id', $lineId))
            ->when($shiftId, fn($q) => $q->where('shift_id', $shiftId))
            ->sum('duration_minutes');

        return compact('plans', 'startDate', 'endDate', 'lineId', 'shiftId', 'downtimeMinutes');
    }

    public function index(Request $request)
    {
        $data = $this->getFilteredData($request);
        $data['lines'] = ProductionLine::all();
        $data['shifts'] = Shift::all();

        return view('reports.index', $data);
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getFilteredData($request);
        $filename = 'laporan-produksi-' . $data['startDate'] . '-sd-' . $data['endDate'] . '.xlsx';

        return Excel::download(new ProductionReportExport($data['plans']), $filename);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getFilteredData($request);
        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'landscape');
        $filename = 'laporan-produksi-' . $data['startDate'] . '-sd-' . $data['endDate'] . '.pdf';

        return $pdf->download($filename);
    }
}
