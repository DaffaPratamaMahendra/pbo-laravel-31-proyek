
@extends('layouts.app')

@section('title', 'Manajemen Tugas')

@section('page-title', 'Manajemen Tugas')

@section('content')

    <!-- Notifikasi Berhasil -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Pencarian dan Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Pencarian dan Filter Tugas</h5>

            <form action="{{ route('tasks.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="search" class="form-label">Nama Tugas</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Cari nama tugas..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="project_id" class="form-label">Proyek</label>
                        <select name="project_id" id="project_id" class="form-select">
                            <option value="">Semua Proyek</option>
                            @foreach ($projects as $project)
                                <option
                                    value="{{ $project->id }}"
                                    {{ request('project_id') == $project->id ? 'selected' : '' }}
                                >
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="todo" {{ request('status') == 'todo' ? 'selected' : '' }}>
                                To Do
                            </option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="priority" class="form-label">Prioritas</label>
                        <select name="priority" id="priority" class="form-select">
                            <option value="">Semua Prioritas</option>
                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>
                                Rendah
                            </option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>
                                Sedang
                            </option>
                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>
                                Tinggi
                            </option>
                            <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>
                                Mendesak
                            </option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Daftar Tugas</h5>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Tugas
                    </a>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Tugas</th>
                            <th>Proyek</th>
                            <th>Penanggung Jawab</th>
                            <th>Jenis</th>
                            <th>Prioritas</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tasks as $index => $task)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <span class="fw-semibold">{{ $task->title }}</span>
                                </td>

                                <td>{{ $task->project->name ?? 'Tidak tersedia' }}</td>

                                <td>{{ $task->assignee->name ?? 'Belum ditentukan' }}</td>

                                <td>{{ ucfirst($task->task_type) }}</td>

                                <td>{{ ucfirst($task->priority) }}</td>

                                <td style="min-width: 130px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div
                                                class="progress-bar bg-success"
                                                role="progressbar"
                                                style="width: {{ $task->progress }}%;"
                                                aria-valuenow="{{ $task->progress }}"
                                                aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>

                                        <small class="fw-semibold">
                                            {{ $task->progress }}%
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    @if ($task->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif ($task->status === 'in_progress')
                                        <span class="badge bg-primary">In Progress</span>
                                    @else
                                        <span class="badge bg-secondary">To Do</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $task->deadline ? $task->deadline->format('d-m-Y') : '-' }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <!-- Detail: Admin dan User -->
                                        <a
                                            href="{{ route('tasks.show', $task->id) }}"
                                            class="btn btn-sm btn-info text-white"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- Edit dan Hapus: Admin saja -->
                                        @if (auth()->user()->role === 'admin')

                                            <a
                                                href="{{ route('tasks.edit', $task->id) }}"
                                                class="btn btn-sm btn-warning"
                                                title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form
                                                action="{{ route('tasks.destroy', $task->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Tidak ada tugas yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted small">
                Menampilkan {{ $tasks->count() }} tugas.
            </div>

        </div>
    </div>

@endsection
