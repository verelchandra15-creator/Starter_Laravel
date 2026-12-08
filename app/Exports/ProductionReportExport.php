<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductionReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(protected Collection $plans)
    {
    }

    public function collection(): Collection
    {
        return $this->plans;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Lini Produksi',
            'Mesin',
            'Produk',
            'Shift',
            'Target (Qty)',
            'Aktual (Qty)',
            'Reject (Qty)',
            'Pencapaian (%)',
        ];
    }

    public function map($plan): array
    {
        return [
            $plan->plan_date->format('Y-m-d'),
            $plan->productionLine->name ?? '-',
            $plan->machine->name ?? '-',
            $plan->product->name ?? '-',
            $plan->shift->name ?? '-',
            $plan->target_qty,
            $plan->total_actual,
            $plan->total_reject,
            $plan->achievement_percent . '%',
        ];
    }
}
