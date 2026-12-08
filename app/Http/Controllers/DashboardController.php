<?php

namespace App\Http\Controllers;

use App\Models\Downtime;
use App\Models\ProductionLine;
use App\Models\ProductionOutput;
use App\Models\ProductionPlan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $plans = ProductionPlan::with(['productionLine', 'machine', 'product', 'shift', 'outputs'])
            ->whereDate('plan_date', $date)
            ->orderBy('production_line_id')
            ->orderBy('shift_id')
            ->get();

        $totalTarget = $plans->sum('target_qty');
        $totalActual = ProductionOutput::whereDate('output_date', $date)->sum('actual_qty');
        $totalReject = ProductionOutput::whereDate('output_date', $date)->sum('reject_qty');
        $totalDowntime = Downtime::whereDate('downtime_date', $date)->sum('duration_minutes');

        $achievementPercent = $totalTarget > 0 ? round(($totalActual / $totalTarget) * 100, 1) : 0;

        $lines = ProductionLine::withCount('machines')->get();
        $lineChartLabels = [];
        $lineChartTargets = [];
        $lineChartActuals = [];

        foreach ($lines as $line) {
            $lineChartLabels[] = $line->name;
            $lineChartTargets[] = (int) $plans->where('production_line_id', $line->id)->sum('target_qty');
            $lineChartActuals[] = (int) ProductionOutput::whereDate('output_date', $date)
                ->where('production_line_id', $line->id)
                ->sum('actual_qty');
        }

        $recentDowntimes = Downtime::with(['productionLine', 'machine', 'shift'])
            ->whereDate('downtime_date', $date)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'date',
            'plans',
            'totalTarget',
            'totalActual',
            'totalReject',
            'totalDowntime',
            'achievementPercent',
            'lineChartLabels',
            'lineChartTargets',
            'lineChartActuals',
            'recentDowntimes'
        ));
    }
}
