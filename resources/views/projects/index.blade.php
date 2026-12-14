@extends('layouts.app')

@section('title', 'Dashboard Ringkasan Proyek — MACI')

@section('content')
    <!-- Page Header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">Overview</div>
                    <h2 class="page-title">Dashboard Ringkasan Proyek</h2>
                    <div class="text-secondary mt-1">
                        Klik baris proyek untuk membuka detail tugas, penanggung jawab, milestone, lampiran, dan log aktivitas.
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-proyek-baru">
                            <i class="ti ti-folder-plus me-1"></i> Tambah Proyek
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Body -->
    <div class="page-body">
        <div class="container-xl">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <div>{{ session('success') }}</div>
                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
            @endif

            <!-- 4 KPI Cards -->
            <div class="row row-deck row-cards mb-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="subheader">Total Proyek</div>
                            <div class="h1 mb-2 mt-1">{{ $totalProyek ?? 0 }}</div>
                            <div class="text-secondary">
                                Rata-rata progres: <strong>{{ $rataRataProgres ?? 0 }}%</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="subheader">Rencana &amp; Berjalan</div>
                            <div class="h1 mb-2 mt-1">{{ $rencanaBerjalan ?? 0 }}</div>
                            <div class="text-secondary">
                                Rencana: {{ $jumlahRencana ?? 0 }} &bull; Berjalan: {{ $jumlahBerjalan ?? 0 }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="subheader">Selesai / Terlambat</div>
                            <div class="h1 mb-2 mt-1">
                                <span class="text-green">{{ $selesai ?? 0 }}</span>
                                <span class="text-secondary fs-3">/ {{ $terlambat ?? 0 }}</span>
                            </div>
                            <div class="text-secondary">Selesai vs Lewat Target</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="subheader">Total Nilai Proyek</div>
                            <div class="h1 mb-2 mt-1">Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}</div>
                            <div class="text-secondary">
                                Tampil: {{ $totalProyek ?? 0 }} proyek
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kalender & Infografis -->
            <div class="row row-deck row-cards">
                <!-- Kolom Kiri: Kalender -->
                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title" id="calendar-month-label">Desember 2026</h3>
                            <div class="card-actions">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" id="prev-month">&lt;</button>
                                    <button type="button" class="btn btn-outline-secondary" id="today-month">Hari Ini</button>
                                    <button type="button" class="btn btn-outline-secondary" id="next-month">&gt;</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3 fs-5 text-secondary">
                                <span><span class="badge bg-primary badge-dot me-1"></span> Hari ini</span>
                                <span><span class="badge bg-azure badge-dot me-1"></span> Ada proyek</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm text-center mb-0" id="simple-calendar">
                                    <thead>
                                        <tr class="text-secondary">
                                            <th>Min</th><th>Sen</th><th>Sel</th><th>Rab</th><th>Kam</th><th>Jum</th><th>Sab</th>
                                        </tr>
                                    </thead>
                                    <tbody id="calendar-body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Infografis -->
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Infografis Distribusi Status Proyek</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="projectStatusChart" style="min-height: 260px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Proyek -->
    <div class="modal modal-blur fade" id="modal-proyek-baru" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form method="POST" action="{{ route('projects.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Proyek Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Proyek</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama proyek..." required>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="rencana">Rencana</option>
                                <option value="berjalan">Berjalan</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Nilai Proyek (Rp)</label>
                            <input type="number" name="budget" class="form-control" placeholder="0" min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary ms-auto">
                        <i class="ti ti-plus me-1"></i> Simpan Proyek
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('projectStatusChart');
            if (ctx) {
                const dist = @json($statusDistribution ?? ['Rencana' => 0, 'Berjalan' => 0, 'Selesai' => 0, 'Terlambat' => 0]);
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(dist),
                        datasets: [{
                            label: 'Jumlah Proyek',
                            data: Object.values(dist),
                            backgroundColor: ['#206bc4', '#4299e1', '#2fb344', '#d63939'],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }

            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            let currentDate = new Date(2026, 11, 14);
            const today = new Date(2026, 11, 14);

            function renderCalendar(date) {
                const year = date.getFullYear();
                const month = date.getMonth();
                document.getElementById('calendar-month-label').textContent = `${monthNames[month]} ${year}`;
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const tbody = document.getElementById('calendar-body');
                tbody.innerHTML = '';

                let row = document.createElement('tr');
                for (let i = 0; i < firstDay; i++) {
                    row.appendChild(document.createElement('td'));
                }
                for (let day = 1; day <= daysInMonth; day++) {
                    if ((firstDay + day - 1) % 7 === 0 && day !== 1) {
                        tbody.appendChild(row);
                        row = document.createElement('tr');
                    }
                    const cell = document.createElement('td');
                    cell.textContent = day;
                    if (year === today.getFullYear() && month === today.getMonth() && day === today.getDate()) {
                        cell.className = 'bg-primary text-white fw-bold rounded';
                    }
                    row.appendChild(cell);
                }
                tbody.appendChild(row);
            }

            document.getElementById('prev-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar(currentDate);
            });
            document.getElementById('next-month').addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar(currentDate);
            });
            document.getElementById('today-month').addEventListener('click', () => {
                currentDate = new Date(today);
                renderCalendar(currentDate);
            });

            renderCalendar(currentDate);
        });
    </script>
@endpush
