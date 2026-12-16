
@extends('layouts.app')

@section('title', 'Dashboard - Manajemen Proyek')

@section('page-title', 'Dashboard')

@section('content')

    <!-- Ringkasan Statistik -->
    <div class="row g-4 mb-4">

        <!-- Total Proyek -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Proyek</p>
                        <h3 class="fw-bold mb-0">{{ $totalProyek }}</h3>
                    </div>
                    <i class="bi bi-folder2-open fs-1 text-primary"></i>
                </div>
            </div>
        </div>

        <!-- Total Tugas -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Tugas</p>
                        <h3 class="fw-bold mb-0">{{ $totalTugas }}</h3>
                    </div>
                    <i class="bi bi-list-task fs-1 text-success"></i>
                </div>
            </div>
        </div>

        <!-- Tugas Selesai -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Tugas Selesai</p>
                        <h3 class="fw-bold mb-0">{{ $tugasSelesai }}</h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Daftar Proyek Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Daftar Proyek Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Progress</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($proyekTerbaru as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $project->name }}</td>

                                <td style="min-width: 180px;">
    <div class="d-flex align-items-center gap-2">
        <div class="progress flex-grow-1" style="height: 10px;">
            <div
                class="progress-bar bg-success"
                role="progressbar"
                style="width: {{ $project->progress }}%;"
                aria-valuenow="{{ $project->progress }}"
                aria-valuemin="0"
                aria-valuemax="100">
            </div>
        </div>

        <span class="fw-semibold">
            {{ $project->progress }}%
        </span>
    </div>
</td>

                               <td>
    @if ($project->progress_status === 'Completed')
        <span class="badge bg-success">
            Completed
        </span>
    @elseif ($project->progress_status === 'In Progress')
        <span class="badge bg-primary">
            In Progress
        </span>
    @else
        <span class="badge bg-secondary">
            Not Started
        </span>
    @endif
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada proyek yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection
