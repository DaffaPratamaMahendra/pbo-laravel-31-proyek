
@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('page-title', 'Detail Proyek')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Detail Proyek</h4>
                    <p class="text-muted mb-0">
                        Informasi lengkap mengenai proyek.
                    </p>
                </div>

                <div class="d-flex gap-2">

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('projects.edit', $project->id) }}"
                           class="btn btn-warning">
                            <i class="bi bi-pencil-square me-2"></i>
                            Edit Proyek
                        </a>

                        <form action="{{ route('projects.destroy', $project->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>
                                Hapus Proyek
                            </button>

                        </form>
                    @endif

                    <a href="{{ route('projects.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>

                </div>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted">Nama Proyek</label>
                <h5 class="fw-bold">{{ $project->name }}</h5>
            </div>

            <div class="mb-3">
                <label class="text-muted">Deskripsi</label>
                <p>{{ $project->description ?? 'Tidak ada deskripsi.' }}</p>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted">Pembuat Proyek</label>
                    <p class="fw-semibold">
                        {{ $project->creator?->name ?? 'Tidak diketahui' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status Proyek</label>
                    <p>
                        <span class="badge bg-primary">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Mulai</label>
                    <p class="fw-semibold">
                        {{ $project->start_date->format('d-m-Y') }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Deadline</label>
                    <p class="fw-semibold">
                        {{ $project->deadline->format('d-m-Y') }}
                    </p>
                </div>
            </div>

        </div>
    </div>

@endsection
