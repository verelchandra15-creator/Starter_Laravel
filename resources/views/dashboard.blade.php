{{-- Halaman Dashboard ringkas menampilkan Welcome Card & Total User --}}
@extends('layouts.app')
@section('title', 'Dashboard — Manajemen User')
@section('page_pretitle', 'OVERVIEW')
@section('page_title', 'Dashboard')

@section('content')
<div class="row row-deck row-cards mb-3">
    <div class="col-lg-8">
        <div class="card welcome-card">
            <div class="card-body">
                <h2 class="mb-1">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</h2>
                <p class="text-secondary mb-3">
                    Aplikasi Manajemen Pengguna berbasis Laravel dan Tabler UI. Anda dapat menambah, mengubah, dan menghapus akun pengguna melalui menu Manajemen User.
                </p>
                <a href="{{ route('users.index') }}" class="btn btn-primary">
                    <i class="ti ti-users me-1"></i> Buka Manajemen User
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total Pengguna</div>
                <div class="h1 mb-2 num">{{ number_format($totalUsers) }}</div>
                <div class="text-secondary small">Akun terdaftar di sistem</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pengguna Terbaru</h3>
        <div class="card-actions">
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Tanggal Daftar</th></tr>
            </thead>
            <tbody>
                @foreach($latestUsers as $u)
                <tr>
                    <td class="fw-medium">{{ $u->name }}</td>
                    <td class="text-secondary">{{ $u->email }}</td>
                    <td class="num text-secondary">{{ $u->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
