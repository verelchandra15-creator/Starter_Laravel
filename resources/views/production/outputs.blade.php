@extends('layouts.app')
@section('title', 'Input Hasil Produksi')
@section('page_pretitle', 'Operasional')
@section('page_title', 'Input Hasil Produksi & Reject')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('production-outputs.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Form Hasil Produksi per Shift</h3></div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label">Referensi Target (Opsional)</label>
                    <select name="production_plan_id" class="form-select">
                        <option value="">-- Tanpa Referensi Target --</option>
                        @foreach($plans as $pl)
                            <option value="{{ $pl->id }}">{{ $pl->plan_date->format('d/m') }} | {{ $pl->productionLine->code }} | {{ $pl->product->name }} ({{ $pl->shift->name }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="output_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}">{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Mesin</label>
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
                <div class="row g-2 mb-2">
                    <div class="col">
                        <label class="form-label required">Hasil Aktual</label>
                        <input type="number" name="actual_qty" class="form-control num" min="0" required>
                    </div>
                    <div class="col">
                        <label class="form-label required">Reject</label>
                        <input type="number" name="reject_qty" class="form-control num" min="0" value="0" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Operator</label>
                    <input type="text" name="operator_name" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Simpan Hasil Produksi</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Riwayat Hasil Produksi</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Tanggal</th><th>Lini / Shift</th><th>Produk</th><th class="text-end">Aktual</th><th class="text-end">Reject</th><th>Operator</th><th class="w-1">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($outputs as $o)
                        <tr>
                            <td class="num">{{ $o->output_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-medium">{{ $o->productionLine->name }}</div>
                                <div class="text-secondary small">{{ $o->shift->name }}</div>
                            </td>
                            <td>{{ $o->product->name }}</td>
                            <td class="text-end num fw-bold text-green">{{ $o->actual_qty }}</td>
                            <td class="text-end num {{ $o->reject_qty > 0 ? 'text-red fw-semibold' : 'text-secondary' }}">{{ $o->reject_qty }}</td>
                            <td>{{ $o->operator_name ?? '-' }}</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editOutput-{{ $o->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('production-outputs.destroy', $o) }}" onsubmit="return confirm('Hapus data ini?')">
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
            <div class="card-footer">{{ $outputs->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

@foreach($outputs as $o)
<div class="modal modal-blur fade" id="editOutput-{{ $o->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('production-outputs.update', $o) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Hasil Produksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Referensi Target (Opsional)</label>
                    <select name="production_plan_id" class="form-select">
                        <option value="">-- Tanpa Referensi Target --</option>
                        @foreach($plans as $pl)
                            <option value="{{ $pl->id }}" @selected($o->production_plan_id == $pl->id)>
                                {{ $pl->plan_date->format('d/m') }} | {{ $pl->productionLine->code }} | {{ $pl->product->name }} ({{ $pl->shift->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="output_date" class="form-control" value="{{ $o->output_date->format('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}" @selected($o->production_line_id == $line->id)>{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Mesin</label>
                    <select name="machine_id" class="form-select">
                        <option value="">-- Pilih Mesin --</option>
                        @foreach($machines as $m)<option value="{{ $m->id }}" @selected($o->machine_id == $m->id)>{{ $m->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Produk</label>
                    <select name="product_id" class="form-select" required>
                        @foreach($products as $p)<option value="{{ $p->id }}" @selected($o->product_id == $p->id)>{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Shift</label>
                    <select name="shift_id" class="form-select" required>
                        @foreach($shifts as $s)<option value="{{ $s->id }}" @selected($o->shift_id == $s->id)>{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col">
                        <label class="form-label required">Hasil Aktual</label>
                        <input type="number" name="actual_qty" class="form-control num" value="{{ $o->actual_qty }}" min="0" required>
                    </div>
                    <div class="col">
                        <label class="form-label required">Reject</label>
                        <input type="number" name="reject_qty" class="form-control num" value="{{ $o->reject_qty }}" min="0" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Operator</label>
                    <input type="text" name="operator_name" class="form-control" value="{{ $o->operator_name }}">
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $o->notes }}</textarea>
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
