
@extends('layouts.app')

@section('title', 'Manajemen Anggota Tim')

@section('page-title', 'Manajemen Anggota Tim')

@section('content')

    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notifikasi Kesalahan --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse ($projects as $project)
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0">{{ $project->name }}</h5>
                <small class="text-muted">
                    {{ $project->members->count() }} anggota tim
                </small>
            </div>

            <div class="card-body">

                <h6 class="mb-3">Daftar Anggota</h6>

                @if ($project->members->isNotEmpty())
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No.</th>
                                    <th>Nama Anggota</th>
                                    <th>Email</th>
                                    <th>Tanggal Bergabung</th>

                                    @if (auth()->user()->role === 'admin')
                                        <th style="width: 120px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($project->members as $index => $member)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $member->name }}</td>

                                        <td>{{ $member->email }}</td>

                                        <td>
                                            {{ $member->pivot->joined_at
                                                ? \Carbon\Carbon::parse($member->pivot->joined_at)->format('d-m-Y')
                                                : '-' }}
                                        </td>

                                        @if (auth()->user()->role === 'admin')
                                            <td>
                                                <form
                                                    action="{{ route('projects.members.destroy', [$project->id, $member->id]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus anggota ini dari proyek?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="bi bi-trash me-1"></i>
                                                        Hapus
                                                    </button>

                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        Belum ada anggota yang terdaftar pada proyek ini.
                    </div>
                @endif

                @if (auth()->user()->role === 'admin')
                    <hr>

                    <h6 class="mb-3">Tambah Anggota Tim</h6>

                    <form action="{{ route('projects.members.store', $project->id) }}" method="POST">
                        @csrf

                        <div class="row align-items-end">

                            <div class="col-md-8 mb-3">
                                <label class="form-label">Pilih Pengguna</label>

                                <select name="user_id" class="form-select" required>
                                    <option value="">-- Pilih Anggota --</option>

                                    @foreach ($users as $user)
                                        @if (!$project->members->contains('id', $user->id))
                                            <option value="{{ $user->id }}">
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endif
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-person-plus me-1"></i>
                                    Tambah Anggota
                                </button>
                            </div>

                        </div>
                    </form>
                @endif

            </div>
        </div>

    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">

                @if (auth()->user()->role === 'admin')
                    <h5>Belum Ada Proyek</h5>
                    <p class="text-muted mb-3">
                        Tambahkan proyek terlebih dahulu sebelum mengelola anggota tim.
                    </p>

                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        Tambah Proyek
                    </a>
                @else
                    <h5>Belum Bergabung dengan Proyek</h5>
                    <p class="text-muted mb-0">
                        Anda belum terdaftar sebagai anggota pada proyek mana pun.
                    </p>
                @endif

            </div>
        </div>
    @endforelse

@endsection
