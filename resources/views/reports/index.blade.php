@extends('layouts.app')
@section('title', 'Laporan Produksi')
@section('page_pretitle', 'Rekapitulasi')
@section('page_title', 'Laporan Pencapaian Produksi')

@section('page_actions')
<a href="{{ route('reports.excel', request()->query()) }}" class="btn btn-success">
    <i class="ti ti-file-spreadsheet me-1"></i> Export Excel
</a>
<a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-danger">
    <i class="ti ti-file-type-pdf me-1"></i> Export PDF
</a>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Lini Produksi</label>
                <select name="production_line_id" class="form-select">
                    <option value="">Semua Lini</option>
                    @foreach($lines as $l)<option value="{{ $l->id }}" @selected($lineId == $l->id)>{{ $l->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Shift</label>
                <select name="shift_id" class="form-select">
                    <option value="">Semua Shift</option>
                    @foreach($shifts as $s)<option value="{{ $s->id }}" @selected($shiftId == $s->id)>{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tabel Pencapaian Target (%)</h3>
        <div class="card-actions text-secondary small">
            Total Downtime Periode: <strong class="text-body num">{{ number_format($downtimeMinutes) }} menit</strong>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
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
                    <th class="text-end">Pencapaian (%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                    @php $pct = $plan->achievement_percent; @endphp
                    <tr>
                        <td class="num">{{ $plan->plan_date->format('d/m/Y') }}</td>
                        <td>{{ $plan->productionLine->name }}</td>
                        <td class="text-secondary">{{ $plan->machine->name ?? '-' }}</td>
                        <td class="fw-medium">{{ $plan->product->name }}</td>
                        <td>{{ $plan->shift->name }}</td>
                        <td class="text-end num">{{ number_format($plan->target_qty) }}</td>
                        <td class="text-end num fw-bold">{{ number_format($plan->total_actual) }}</td>
                        <td class="text-end num {{ $plan->total_reject > 0 ? 'text-red' : 'text-secondary' }}">{{ number_format($plan->total_reject) }}</td>
                        <td class="text-end">
                            <span class="badge bg-{{ $pct >= 100 ? 'green' : ($pct >= 80 ? 'yellow' : 'red') }}-lt num">{{ $pct }}%</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-4">Tidak ada data pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
