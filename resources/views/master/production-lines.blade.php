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
                    <thead><tr><th>Kode</th><th>Nama Lini</th><th>Status</th><th class="w-1">Aksi</th></tr></thead>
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
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editLine-{{ $line->id }}">
                                        <i class="ti ti-edit icon"></i>
                                    </button>
                                    <form method="POST" action="{{ route('production-lines.destroy', $line) }}" onsubmit="return confirm('Hapus lini ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash icon"></i></button>
                                    </form>
                                </div>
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

@foreach($lines as $line)
<div class="modal modal-blur fade" id="editLine-{{ $line->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('production-lines.update', $line) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Lini Produksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label required">Kode Lini</label>
                    <input type="text" name="code" class="form-control" value="{{ $line->code }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Nama Lini</label>
                    <input type="text" name="name" class="form-control" value="{{ $line->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description" class="form-control" rows="2">{{ $line->description }}</textarea>
                </div>
                <label class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" @checked($line->is_active)>
                    <span class="form-check-label">Status Aktif</span>
                </label>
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
