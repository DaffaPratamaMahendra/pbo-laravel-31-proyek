
@extends('layouts.app')

@section('title', 'Tambah Proyek')

@section('page-title', 'Tambah Proyek')

@section('content')

    <div class="card border-0 shadow-sm">
        @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div class="card-body p-4">

            <h4 class="fw-bold mb-1">Tambah Proyek Baru</h4>
            <p class="text-muted mb-4">
                Lengkapi informasi berikut untuk membuat proyek baru.
            </p>

            <form action="{{ route('projects.store') }}" method="POST">
    @csrf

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
                        placeholder="Masukkan nama proyek"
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
                        placeholder="Jelaskan tujuan dan informasi proyek"
                    ></textarea>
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
                            required
                        >
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>
                        Simpan Proyek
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
