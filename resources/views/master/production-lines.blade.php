@extends('layouts.app')
@section('title', 'Master Lini Produksi')
@section('page_pretitle', 'Data Master')
@section('page_title', 'Lini Produksi')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('production-lines.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Tambah Lini Produksi</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Kode Lini</label>
                    <input type="text" name="code" class="form-control" placeholder="LINE-A" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Nama Lini</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" checked>
                    <span class="form-check-label">Status Aktif</span>
                </label>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Lini</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Lini Produksi</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Kode</th><th>Nama Lini</th><th>Status</th><th class="w-1"></th></tr></thead>
                    <tbody>
                        @foreach($lines as $line)
                        <tr>
                            <td><span class="badge bg-azure-lt">{{ $line->code }}</span></td>
                            <td>
                                <div class="fw-medium">{{ $line->name }}</div>
                                @if($line->description)<div class="text-secondary small">{{ $line->description }}</div>@endif
                            </td>
                            <td><span class="badge bg-{{ $line->is_active ? 'green' : 'secondary' }}-lt">{{ $line->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('production-lines.destroy', $line) }}" onsubmit="return confirm('Hapus lini ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash icon"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $lines->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
