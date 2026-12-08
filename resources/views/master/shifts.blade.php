@extends('layouts.app')
@section('title', 'Master Shift')
@section('page_pretitle', 'Data Master')
@section('page_title', 'Shift Kerja')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('shifts.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Tambah Shift</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Nama Shift</label>
                    <input type="text" name="name" class="form-control" placeholder="Shift 1 (Pagi)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required">Jam Selesai</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary w-100">Simpan Shift</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Daftar Shift Kerja</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Nama Shift</th><th>Jam Mulai</th><th>Jam Selesai</th><th class="w-1"></th></tr></thead>
                    <tbody>
                        @foreach($shifts as $s)
                        <tr>
                            <td class="fw-medium">{{ $s->name }}</td>
                            <td class="num">{{ $s->start_time }}</td>
                            <td class="num">{{ $s->end_time }}</td>
                            <td>
                                <form method="POST" action="{{ route('shifts.destroy', $s) }}" onsubmit="return confirm('Hapus shift ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-ghost-danger"><i class="ti ti-trash icon"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
