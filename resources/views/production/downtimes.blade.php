@extends('layouts.app')
@section('title', 'Catatan Downtime Mesin')
@section('page_pretitle', 'Operasional')
@section('page_title', 'Catatan Downtime Mesin')

@section('content')
<div class="row row-cards">
    <div class="col-lg-4">
        <form class="card" method="POST" action="{{ route('downtimes.store') }}">
            @csrf
            <div class="card-header"><h3 class="card-title">Input Downtime</h3></div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="downtime_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}">{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Mesin</label>
                    <select name="machine_id" class="form-select" required>
                        @foreach($machines as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach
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
                        <label class="form-label required">Jam Mulai</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col">
                        <label class="form-label required">Jam Selesai</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Kategori</label>
                    <select name="category" class="form-select" required>
                        <option value="Mekanik">Mekanik</option>
                        <option value="Elektrik">Elektrik</option>
                        <option value="Material">Material</option>
                        <option value="Setup/Changeover">Setup/Changeover</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Penyebab / Alasan</label>
                    <input type="text" name="reason" class="form-control" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-warning w-100">Simpan Downtime</button>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Riwayat Downtime Mesin</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Tanggal</th><th>Mesin / Lini</th><th>Kategori</th><th>Alasan</th><th class="text-end">Durasi</th><th class="w-1">Aksi</th></tr></thead>
                    <tbody>
                        @foreach($downtimes as $dt)
                        <tr>
                            <td class="num">
                                <div>{{ $dt->downtime_date->format('d/m/Y') }}</div>
                                <div class="text-secondary small">{{ $dt->shift->name }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $dt->machine->name }}</div>
                                <div class="text-secondary small">{{ $dt->productionLine->name }}</div>
                            </td>
                            <td><span class="badge bg-secondary-lt">{{ $dt->category }}</span></td>
                            <td>{{ $dt->reason }}</td>
                            <td class="text-end num fw-bold text-orange">{{ $dt->duration_minutes }} mnt</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-ghost-primary" data-bs-toggle="modal" data-bs-target="#editDowntime-{{ $dt->id }}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('downtimes.destroy', $dt) }}" onsubmit="return confirm('Hapus catatan?')">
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
            <div class="card-footer">{{ $downtimes->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>

@foreach($downtimes as $dt)
<div class="modal modal-blur fade" id="editDowntime-{{ $dt->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('downtimes.update', $dt) }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Catatan Downtime</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label required">Tanggal</label>
                    <input type="date" name="downtime_date" class="form-control" value="{{ $dt->downtime_date->format('Y-m-d') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Lini Produksi</label>
                    <select name="production_line_id" class="form-select" required>
                        @foreach($lines as $line)<option value="{{ $line->id }}" @selected($dt->production_line_id == $line->id)>{{ $line->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Mesin</label>
                    <select name="machine_id" class="form-select" required>
                        @foreach($machines as $m)<option value="{{ $m->id }}" @selected($dt->machine_id == $m->id)>{{ $m->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Shift</label>
                    <select name="shift_id" class="form-select" required>
                        @foreach($shifts as $s)<option value="{{ $s->id }}" @selected($dt->shift_id == $s->id)>{{ $s->name }}</option>@endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col">
                        <label class="form-label required">Jam Mulai</label>
                        <input type="time" name="start_time" class="form-control" value="{{ \Illuminate\Support\Str::substr($dt->start_time, 0, 5) }}" required>
                    </div>
                    <div class="col">
                        <label class="form-label required">Jam Selesai</label>
                        <input type="time" name="end_time" class="form-control" value="{{ \Illuminate\Support\Str::substr($dt->end_time, 0, 5) }}" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Kategori</label>
                    <select name="category" class="form-select" required>
                        @foreach(['Mekanik', 'Elektrik', 'Material', 'Setup/Changeover', 'Lainnya'] as $cat)
                            <option value="{{ $cat }}" @selected($dt->category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label required">Penyebab / Alasan</label>
                    <input type="text" name="reason" class="form-control" value="{{ $dt->reason }}" required>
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
