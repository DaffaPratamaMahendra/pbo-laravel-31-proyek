
@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('page-title', 'Manajemen Proyek')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Judul dan Tombol Tambah -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Proyek</h4>
            <p class="text-muted mb-0">
                Kelola proyek yang sedang berjalan.
            </p>
        </div>

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Proyek
            </a>
        @endif
    </div>

    <!-- Tabel Proyek -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Pembuat</th>
                            <th>Tanggal Mulai</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($projects as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $project->name }}
                                </td>

                                <td>
                                    {{ $project->creator?->name ?? 'Tidak diketahui' }}
                                </td>

                                <td>
                                    {{ $project->start_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $project->deadline->format('d-m-Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1 flex-wrap">

                                        <!-- Detail untuk Admin dan User -->
                                        <a
                                            href="{{ route('projects.show', $project->id) }}"
                                            class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>

                                        @if (auth()->user()->role === 'admin')

                                            <!-- Edit hanya untuk Admin -->
                                            <a
                                                href="{{ route('projects.edit', $project->id) }}"
                                                class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Edit
                                            </a>

                                            <!-- Hapus hanya untuk Admin -->
                                            <form
                                                action="{{ route('projects.destroy', $project->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data proyek.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection
