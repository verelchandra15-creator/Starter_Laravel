@extends('layouts.app')
@section('title', 'Master Produk')
@section('page_pretitle', 'Data Master')
@section('page_title', 'Katalog Produk')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('products.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Tambah Produk</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Kode Produk</label>
                    <input type="text" name="code" class="form-control" placeholder="BED-EL-01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" placeholder="Hospital Bed">
                </div>
                <div class="mb-3">
                    <label class="form-label required">Satuan</label>
                    <input type="text" name="unit" class="form-control" value="Unit" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Produk</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Produk</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Satuan</th><th class="w-1">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($products as $p)
                        <tr>
                            <td><span class="badge bg-azure-lt">{{ $p->code }}</span></td>
                            <td class="fw-medium">{{ $p->name }}</td>
                            <td class="text-secondary">{{ $p->category ?? '-' }}</td>
                            <td>{{ $p->unit }}</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editProduct-{{ $p->id }}">
                                        <i class="ti ti-edit icon"></i>
                                    </button>
                                    <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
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
            <div class="card-footer">{{ $products->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

@foreach($products as $p)
<div class="modal modal-blur fade" id="editProduct-{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('products.update', $p) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label required">Kode Produk</label>
                    <input type="text" name="code" class="form-control" value="{{ $p->code }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="{{ $p->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ $p->category }}">
                </div>
                <div class="mb-3">
                    <label class="form-label required">Satuan</label>
                    <input type="text" name="unit" class="form-control" value="{{ $p->unit }}" required>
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
