{{-- Halaman Dashboard Tabler UI: Welcome Card, KPI Produksi, Grafik per Lini, Log Downtime, & Tabel Pencapaian (%) --}}
@extends('layouts.app')
@section('title', 'Dashboard — PT MAKL')
@section('page_pretitle', 'OVERVIEW')
@section('page_title', 'Dashboard')

@section('page_actions')
<form method="GET" class="d-flex gap-2">
    <input type="date" name="date" value="{{ $date }}" class="form-control">
    <button class="btn btn-outline-secondary">Filter</button>
</form>
@endsection

@section('content')
<div class="row row-deck row-cards mb-3">
    <!-- Welcome Back Hero Card (seperti preview Tabler) -->
    <div class="col-lg-6">
        <div class="card welcome-card">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h2 class="mb-1">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
                    <p class="text-secondary mb-3">
                        Pantau target vs aktual produksi harian PT Mega Andalan Kalasan untuk tanggal
                        <strong class="text-body num">{{ $date }}</strong>.
                    </p>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-6">
                        <div class="subheader">Target Hari Ini</div>
                        <div class="h2 mb-1 num">{{ number_format($totalTarget) }} <span class="fs-5 text-secondary fw-normal">unit</span></div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="subheader">Aktual & Pencapaian</div>
                        <div class="h2 mb-1 num d-flex align-items-baseline gap-2">
                            <span>{{ number_format($totalActual) }}</span>
                            <span class="badge bg-{{ $achievementPercent >= 100 ? 'green' : ($achievementPercent >= 80 ? 'yellow' : 'red') }}-lt fs-6">
                                {{ $achievementPercent }}%
                            </span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-{{ $achievementPercent >= 100 ? 'green' : ($achievementPercent >= 80 ? 'yellow' : 'red') }}"
                                 style="width: {{ min($achievementPercent, 100) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Produk Reject</div>
                @php
                    $rejectRate = ($totalActual + $totalReject) > 0 ? round(($totalReject / ($totalActual + $totalReject)) * 100, 1) : 0;
                @endphp
                <div class="h1 mb-2 text-red num">{{ number_format($totalReject) }} <span class="fs-4 text-secondary fw-normal">unit</span></div>
                <div class="text-secondary small">Reject rate: <span class="num fw-semibold">{{ $rejectRate }}%</span></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Downtime Mesin</div>
                <div class="h1 mb-2 text-orange num">{{ number_format($totalDowntime) }} <span class="fs-4 text-secondary fw-normal">menit</span></div>
                <div class="text-secondary small">{{ $recentDowntimes->count() }} kejadian tercatat hari ini</div>
            </div>
        </div>
    </div>
</div>

<div class="row row-deck row-cards mb-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Target vs Aktual per Lini ({{ $date }})</h3>
            </div>
            <div class="card-body">
                <canvas id="lineChart" height="130"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Downtime Mesin Terbaru</h3>
                <div class="card-actions">
                    <a href="{{ route('downtimes.index') }}" class="btn btn-sm btn-ghost-primary">Lihat semua</a>
                </div>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentDowntimes as $dt)
                    <div class="list-group-item">
                        <div class="row align-items-center">
                            <div class="col text-truncate">
                                <div class="text-body fw-semibold">{{ $dt->machine->name }}</div>
                                <div class="text-secondary text-truncate mt-n1 small">
                                    {{ $dt->productionLine->name }} • {{ $dt->shift->name }} — {{ $dt->reason }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-orange-lt num">{{ $dt->duration_minutes }} mnt</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center text-secondary py-4">Tidak ada downtime pada tanggal ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tabel Pencapaian Target (%) — {{ $date }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center">
                <i class="ti ti-download me-1"></i> Export Laporan
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
                <tr>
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
                @forelse($plans as $plan)
                    @php $pct = $plan->achievement_percent; @endphp
                    <tr>
                        <td>
                            <span class="badge bg-azure-lt me-1">{{ $plan->productionLine->code }}</span>
                            {{ $plan->productionLine->name }}
                        </td>
                        <td class="text-secondary">{{ $plan->machine->name ?? '-' }}</td>
                        <td class="fw-medium">{{ $plan->product->name }}</td>
                        <td>{{ $plan->shift->name }}</td>
                        <td class="text-end num">{{ number_format($plan->target_qty) }}</td>
                        <td class="text-end num fw-bold">{{ number_format($plan->total_actual) }}</td>
                        <td class="text-end num {{ $plan->total_reject > 0 ? 'text-red fw-semibold' : 'text-secondary' }}">{{ number_format($plan->total_reject) }}</td>
                        <td class="text-end">
                            <span class="badge bg-{{ $pct >= 100 ? 'green' : ($pct >= 80 ? 'yellow' : 'red') }}-lt num">
                                {{ $pct }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada target produksi untuk tanggal {{ $date }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('lineChart'), {
    type: 'bar',
    data: {
        labels: @json($lineChartLabels),
        datasets: [
            { label: 'Target', data: @json($lineChartTargets), backgroundColor: '#cbd5e1', borderRadius: 4 },
            { label: 'Aktual', data: @json($lineChartActuals), backgroundColor: '#066fd1', borderRadius: 4 }
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
