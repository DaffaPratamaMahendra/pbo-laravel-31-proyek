
@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('page-title', 'Edit Tugas')

@section('content')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">Form Edit Tugas</h5>

            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="project_id" class="form-label">Proyek</label>
                    <select name="project_id" id="project_id"
                        class="form-select @error('project_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Proyek --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}"
                                {{ old('project_id', $task->project_id) == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Nama Tugas</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $task->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="assigned_to" class="form-label">Penanggung Jawab</label>
                        <select name="assigned_to" id="assigned_to"
                            class="form-select @error('assigned_to') is-invalid @enderror">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="task_type" class="form-label">Jenis Tugas</label>
                        <select name="task_type" id="task_type"
                            class="form-select @error('task_type') is-invalid @enderror" required>
                            <option value="development"
                                {{ old('task_type', $task->task_type) == 'development' ? 'selected' : '' }}>
                                Development
                            </option>
                            <option value="design"
                                {{ old('task_type', $task->task_type) == 'design' ? 'selected' : '' }}>
                                Design
                            </option>
                        </select>
                        @error('task_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="priority" class="form-label">Prioritas</label>
                    <select name="priority" id="priority"
                        class="form-select @error('priority') is-invalid @enderror" required>
                        <option value="low"
                            {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>
                            Rendah
                        </option>
                        <option value="medium"
                            {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>
                            Sedang
                        </option>
                        <option value="high"
                            {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>
                            Tinggi
                        </option>
                        <option value="urgent"
                            {{ old('priority', $task->priority) == 'urgent' ? 'selected' : '' }}>
                            Mendesak
                        </option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date"
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}">
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" name="deadline" id="deadline"
                            class="form-control @error('deadline') is-invalid @enderror"
                            value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}"
                            required>
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection