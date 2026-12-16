
@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('page-title', 'Detail Tugas')

@section('content')

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Detail Tugas --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Detail Tugas</h5>

                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted">Nama Tugas</label>
                    <p class="fw-semibold">{{ $task->title }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Proyek</label>
                    <p class="fw-semibold">{{ $task->project->name ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Penanggung Jawab</label>
                    <p class="fw-semibold">{{ $task->assignee->name ?? 'Belum ditentukan' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Dibuat Oleh</label>
                    <p class="fw-semibold">{{ $task->creator->name ?? '-' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Jenis Tugas</label>
                    <p class="fw-semibold">{{ ucfirst($task->task_type) }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Prioritas</label>
                    <p class="fw-semibold">{{ ucfirst($task->priority) }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Mulai</label>
                    <p class="fw-semibold">
                        {{ $task->start_date ? $task->start_date->format('d-m-Y') : '-' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Deadline</label>
                    <p class="fw-semibold">
                        {{ $task->deadline ? $task->deadline->format('d-m-Y') : '-' }}
                    </p>
                </div>

                <div class="col-12 mb-3">
                    <label class="text-muted">Deskripsi</label>
                    <p>{{ $task->description ?: 'Tidak ada deskripsi.' }}</p>
                </div>

                <div class="col-12 mb-4">
                    <label class="text-muted">Progress Tugas</label>

                    <div class="progress mb-2" style="height: 12px;">
                        <div class="progress-bar bg-success"
                            role="progressbar"
                            style="width: {{ $task->progress }}%;"
                            aria-valuenow="{{ $task->progress }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                    <strong>{{ $task->progress }}%</strong>
                </div>

                <div class="col-12 mb-4">
                    <label class="text-muted">Status Tugas</label>
                    <div>
                        @if ($task->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @elseif ($task->status === 'in_progress')
                            <span class="badge bg-primary">In Progress</span>
                        @else
                            <span class="badge bg-secondary">To Do</span>
                        @endif
                    </div>
                </div>
            </div>

            <hr>

            {{-- Form Progress --}}
            @if (auth()->user()->role === 'admin' || (int) auth()->id() === (int) $task->assigned_to)

                <h5 class="fw-bold mb-3">Perbarui Progress Tugas</h5>

                <form action="{{ route('tasks.updateProgress', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="progress" class="form-label">Progress Baru (%)</label>

                        <input
                            type="number"
                            name="progress"
                            id="progress"
                            class="form-control @error('progress') is-invalid @enderror"
                            min="0"
                            max="100"
                            value="{{ old('progress', $task->progress) }}"
                            required
                        >

                        @error('progress')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Catatan Perubahan</label>

                        <textarea
                            name="note"
                            id="note"
                            rows="3"
                            class="form-control @error('note') is-invalid @enderror"
                            placeholder="Masukkan catatan perubahan progress (opsional)"
                        >{{ old('note') }}</textarea>

                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        Simpan Progress
                    </button>
                </form>

            @endif

        </div>
    </div>

    {{-- Riwayat Perubahan Progress --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Perubahan Progress
            </h5>

            @forelse ($task->updates->sortByDesc('created_at') as $update)
                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <strong>
                            {{ $update->user->name ?? 'Pengguna tidak diketahui' }}
                        </strong>

                        <small class="text-muted">
                            {{ $update->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </small>
                    </div>

                    <p class="mb-1 mt-2">
                        Progress berubah dari
                        <strong>{{ $update->old_progress }}%</strong>
                        menjadi
                        <strong>{{ $update->new_progress }}%</strong>
                    </p>

                    <p class="mb-0 text-muted">
                        Catatan: {{ $update->note ?: 'Tidak ada catatan.' }}
                    </p>

                </div>
            @empty
                <p class="text-muted mb-0">
                    Belum ada riwayat perubahan progress.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Manajemen Komentar --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-chat-dots me-2"></i>
                Komentar Tugas
            </h5>

            {{-- Form Tambah Komentar --}}
            <form action="{{ route('comments.store', $task->id) }}" method="POST" class="mb-4">
                @csrf

                <div class="mb-3">
                    <label for="body" class="form-label">Tulis Komentar</label>

                    <textarea
                        name="body"
                        id="body"
                        rows="3"
                        class="form-control @error('body') is-invalid @enderror"
                        placeholder="Tulis komentar mengenai tugas ini..."
                        required
                    >{{ old('body') }}</textarea>

                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i>
                    Kirim Komentar
                </button>
            </form>

            <hr>

            {{-- Daftar Komentar --}}
            <h6 class="fw-bold mb-3">Daftar Komentar</h6>

            @forelse ($task->comments as $comment)

                <div class="border rounded p-3 mb-3">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                        <div>
                            <strong>
                                {{ $comment->user->name ?? 'Pengguna tidak diketahui' }}
                            </strong>

                            <div class="text-muted small">
                                {{ $comment->created_at->format('d-m-Y H:i') }}
                            </div>
                        </div>

                        {{-- Tombol Edit dan Hapus --}}
                        @if (auth()->user()->role === 'admin' || auth()->id() === $comment->user_id)

                            <div class="d-flex gap-2">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#editComment{{ $comment->id }}"
                                >
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </button>

                                <form
                                    action="{{ route('comments.destroy', $comment->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus komentar ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        @endif

                    </div>

                    <p class="mt-3 mb-2">{{ $comment->body }}</p>

                    {{-- Form Edit Komentar --}}
                    @if (auth()->user()->role === 'admin' || auth()->id() === $comment->user_id)

                        <div class="collapse mt-3" id="editComment{{ $comment->id }}">

                            <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-2">
                                    <textarea
                                        name="body"
                                        rows="3"
                                        class="form-control"
                                        required
                                    >{{ $comment->body }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-sm btn-primary">
                                    Simpan Perubahan
                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            @empty

                <div class="text-center text-muted py-4">
                    <i class="bi bi-chat-square-text fs-2"></i>
                    <p class="mt-2 mb-0">Belum ada komentar untuk tugas ini.</p>
                </div>

            @endforelse

        </div>
    </div>

@endsection
