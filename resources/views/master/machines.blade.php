@extends('layouts.app')
@section('title', 'Master Mesin')
@section('page_pretitle', 'Data Master')
@section('page_title', 'Daftar Mesin')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('machines.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Tambah Mesin</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}">{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Kode Mesin</label>
                    <input type="text" name="code" class="form-control" placeholder="MC-LAS-01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Nama Mesin</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Status</label>
                    <select name="status" class="form-select">
                        <option value="running">Running</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="idle">Idle</option>
                    </select>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Mesin</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Mesin</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Kode</th><th>Nama Mesin</th><th>Lini</th><th>Status</th><th class="w-1"></th></tr></thead>
                    <tbody>
                        @foreach($machines as $m)
                        <tr>
                            <td><span class="badge bg-azure-lt">{{ $m->code }}</span></td>
                            <td class="fw-medium">{{ $m->name }}</td>
                            <td class="text-secondary">{{ $m->productionLine->name }}</td>
                            <td><span class="badge bg-{{ $m->status === 'running' ? 'green' : ($m->status === 'maintenance' ? 'yellow' : 'secondary') }}-lt">{{ ucfirst($m->status) }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('machines.destroy', $m) }}" onsubmit="return confirm('Hapus mesin ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash icon"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $machines->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
