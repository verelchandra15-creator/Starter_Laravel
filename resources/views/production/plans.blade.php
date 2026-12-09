@extends('layouts.app')
@section('title', 'Target Produksi')
@section('page_pretitle', 'Operasional')
@section('page_title', 'Target Produksi Harian')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('production-plans.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Input Target Baru</h3></div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="plan_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}">{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Mesin (Opsional)</label>
                    <select name="machine_id" class="form-select">
                        <option value="">-- Pilih Mesin --</option>
                        @foreach($machines as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Produk</label>
                    <select name="product_id" class="form-select" required>
                        @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Shift</label>
                    <select name="shift_id" class="form-select" required>
                        @foreach($shifts as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Target Qty</label>
                    <input type="number" name="target_qty" class="form-control num" min="1" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Simpan Target</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Target Produksi</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Tanggal</th><th>Lini / Shift</th><th>Produk</th><th class="text-end">Target</th><th class="text-end">Aktual</th><th class="text-end">%</th><th class="w-1">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($plans as $plan)
                        @php $pct = $plan->achievement_percent; @endphp
                        <tr>
                            <td class="num">{{ $plan->plan_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-medium">{{ $plan->productionLine->name }}</div>
                                <div class="text-secondary small">{{ $plan->shift->name }}</div>
                            </td>
                            <td>{{ $plan->product->name }}</td>
                            <td class="text-end num">{{ $plan->target_qty }}</td>
                            <td class="text-end num fw-bold">{{ $plan->total_actual }}</td>
                            <td class="text-end">
                                <span class="badge bg-{{ $pct >= 100 ? 'green' : ($pct >= 80 ? 'yellow' : 'red') }}-lt num">{{ $pct }}%</span>
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editPlan-{{ $plan->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('production-plans.destroy', $plan) }}" onsubmit="return confirm('Hapus target ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $plans->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

@foreach($plans as $plan)
<div class="modal modal-blur fade" id="editPlan-{{ $plan->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('production-plans.update', $plan) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Target Produksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="plan_date" class="form-control" value="{{ $plan->plan_date->format('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}" @selected($plan->production_line_id == $line->id)>{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Mesin (Opsional)</label>
                    <select name="machine_id" class="form-select">
                        <option value="">-- Pilih Mesin --</option>
                        @foreach($machines as $m)<option value="{{ $m->id }}" @selected($plan->machine_id == $m->id)>{{ $m->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Produk</label>
                    <select name="product_id" class="form-select" required>
                        @foreach($products as $p)<option value="{{ $p->id }}" @selected($plan->product_id == $p->id)>{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Shift</label>
                    <select name="shift_id" class="form-select" required>
                        @foreach($shifts as $s)<option value="{{ $s->id }}" @selected($plan->shift_id == $s->id)>{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Target Qty</label>
                    <input type="number" name="target_qty" class="form-control num" value="{{ $plan->target_qty }}" min="1" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $plan->notes }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
