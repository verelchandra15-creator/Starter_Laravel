{{-- Halaman Manajemen User Tabler UI: form tambah + role di kiri, tabel daftar + modal edit & hapus di kanan --}}
@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page_pretitle', 'Pengaturan')
@section('page_title', 'Manajemen User')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Tambah User Baru</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Operator Shift 1" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="user@makl.co.id" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Role --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="supervisor" {{ old('role') === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                        <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Simpan User</button>
            </div>
        </form>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Pengguna Terdaftar</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th class="w-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        @php
                            $roleBadge = match($u->role ?? 'operator') {
                                'admin' => 'bg-purple-lt',
                                'supervisor' => 'bg-blue-lt',
                                default => 'bg-azure-lt',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm bg-azure-lt">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                                    <div>
                                        <span class="fw-medium">{{ $u->name }}</span>
                                        @if(auth()->id() === $u->id)
                                            <span class="badge bg-green-lt ms-1">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $u->email }}</td>
                            <td>
                                <span class="badge {{ $roleBadge }} text-capitalize">{{ $u->role ?? 'operator' }}</span>
                            </td>
                            <td class="num text-secondary">{{ $u->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editUser-{{ $u->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    @if(auth()->id() !== $u->id)
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

@foreach($users as $u)
<div class="modal modal-blur fade" id="editUser-{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('users.update', $u) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label required">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ $u->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $u->email }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ ($u->role ?? 'operator') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="supervisor" {{ ($u->role ?? 'operator') === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                        <option value="operator" {{ ($u->role ?? 'operator') === 'operator' ? 'selected' : '' }}>Operator</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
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
