
@extends('layouts.app')

@section('title', 'Edit Proyek')

@section('page-title', 'Edit Proyek')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-1">Edit Proyek</h4>
            <p class="text-muted mb-4">
                Perbarui informasi proyek yang dipilih.
            </p>

           <form action="{{ route('projects.update', $project->id) }}" method="POST">
    @csrf
    @method('PUT')
                <!-- Nama Proyek -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Nama Proyek
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="{{ $project->name }}"
                        required
                    >
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">
                        Deskripsi Proyek
                    </label>
                    <textarea
                        class="form-control"
                        id="description"
                        name="description"
                        rows="4"
                    >{{ $project->description }}</textarea>
                </div>

                <!-- Tanggal -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label fw-semibold">
                            Tanggal Mulai
                        </label>
                        <input
                            type="date"
                            class="form-control"
                            id="start_date"
                            name="start_date"
                            value="{{ $project->start_date->format('Y-m-d') }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="deadline" class="form-label fw-semibold">
                            Deadline
                        </label>
                        <input
                            type="date"
                            class="form-control"
                            id="deadline"
                            name="deadline"
                            value="{{ $project->deadline->format('Y-m-d') }}"
                            required
                        >
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('projects.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
