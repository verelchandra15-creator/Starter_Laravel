<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        h2 { margin-bottom: 4px; color: #066fd1; }
        .meta { margin-bottom: 14px; color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        th { background: #f1f5f9; text-align: left; font-size: 10px; text-transform: uppercase; }
        .text-end { text-align: right; }
    </style>
</head>
<body>
    <h2>PT MAKL — Laporan Monitoring Produksi</h2>
    <div class="meta">Periode: {{ $startDate }} s/d {{ $endDate }} | Total Downtime: {{ number_format($downtimeMinutes) }} menit</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Lini Produksi</th>
                <th>Mesin</th>
                <th>Produk</th>
                <th>Shift</th>
                <th class="text-end">Target</th>
                <th class="text-end">Aktual</th>
                <th class="text-end">Reject</th>
                <th class="text-end">Pencapaian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($plans as $plan)
            <tr>
                <td>{{ $plan->plan_date->format('d/m/Y') }}</td>
                <td>{{ $plan->productionLine->name }}</td>
                <td>{{ $plan->machine->name ?? '-' }}</td>
                <td>{{ $plan->product->name }}</td>
                <td>{{ $plan->shift->name }}</td>
                <td class="text-end">{{ number_format($plan->target_qty) }}</td>
                <td class="text-end">{{ number_format($plan->total_actual) }}</td>
                <td class="text-end">{{ number_format($plan->total_reject) }}</td>
                <td class="text-end">{{ $plan->achievement_percent }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
