
@extends('layouts.app')

@section('title', 'Laporan Proyek')

@section('page-title', 'Laporan Proyek')

@section('content')

    <!-- Ringkasan Laporan -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-muted mb-2">Total Proyek</div>
                    <h3 class="fw-bold mb-0">{{ $totalProyek }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-muted mb-2">Total Tugas</div>
                    <h3 class="fw-bold mb-0">{{ $totalTugas }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-muted mb-2">Tugas Selesai</div>
                    <h3 class="fw-bold mb-0">{{ $tugasSelesai }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Laporan Proyek -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Laporan Kesehatan Proyek</h5>
                    <p class="text-muted small mb-0">
                        Informasi progres dan kondisi setiap proyek.
                    </p>
                </div>

                <button
                    type="button"
                    class="btn btn-outline-primary"
                    onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>
                    Cetak Laporan
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Progres Aktual</th>
                            <th>Progres Harapan</th>
                            <th>Selisih Progres</th>
                            <th>Tugas Terlambat</th>
                            <th>Kondisi Proyek</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporanProyek as $index => $laporan)

                            @php
                                $project = $laporan['project'];
                                $health = $laporan['health'];
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $project->name }}
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        Deadline:
                                        {{ $project->deadline->format('d-m-Y') }}
                                    </small>
                                </td>

                                <td style="min-width: 150px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div
                                                class="progress-bar bg-success"
                                                style="width: {{ $health['actual_progress'] }}%;">
                                            </div>
                                        </div>
                                        <small class="fw-semibold">
                                            {{ $health['actual_progress'] }}%
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    {{ $health['expected_progress'] }}%
                                </td>

                                <td>
                                    @if ($health['progress_difference'] > 0)
                                        <span class="text-success fw-semibold">
                                            +{{ $health['progress_difference'] }}%
                                        </span>
                                    @elseif ($health['progress_difference'] < 0)
                                        <span class="text-danger fw-semibold">
                                            {{ $health['progress_difference'] }}%
                                        </span>
                                    @else
                                        <span class="fw-semibold">0%</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($health['overdue_tasks'] > 0)
                                        <span class="badge bg-danger">
                                            {{ $health['overdue_tasks'] }} Tugas
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Tidak Ada
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($health['health_status'] === 'on_track')
                                        <span class="badge bg-success">
                                            {{ $health['health_label'] }}
                                        </span>
                                    @elseif ($health['health_status'] === 'at_risk')
                                        <span class="badge bg-warning text-dark">
                                            {{ $health['health_label'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            {{ $health['health_label'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data proyek untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection