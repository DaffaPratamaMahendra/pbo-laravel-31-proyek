
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Manajemen Proyek')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #212529;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .sidebar h4 {
            margin-bottom: 35px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background-color: #343a40;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
            min-width: 0;
            box-sizing: border-box;
            overflow-x: hidden;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
                width: 100%;
            }
        }

        /* Pengaturan khusus tampilan cetak */
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 11px;
            }

            .sidebar,
            .topbar,
            button[onclick="window.print()"] {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                overflow: visible !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .card-body {
                padding: 0 !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                font-size: 10px;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            th, td {
                padding: 8px !important;
            }

            .progress {
                border: 1px solid #ccc;
            }

            .badge {
                border: 1px solid #999;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <h4>
            <i class="bi bi-kanban-fill"></i>
            Project Manager
        </h4>

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-grid me-2"></i>
            Dashboard
        </a>

        <a href="{{ route('projects.index') }}">
            <i class="bi bi-folder me-2"></i>
            Manajemen Proyek
        </a>

        <a href="{{ route('tasks.index') }}">
            <i class="bi bi-list-task me-2"></i>
            Manajemen Tugas
        </a>

        <a href="{{ route('team-members.index') }}" class="nav-link text-white">
            <i class="bi bi-people me-2"></i>
            <span>Anggota Tim</span>
        </a>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('reports.projects') }}">
                <i class="bi bi-graph-up me-2"></i>
                Laporan
            </a>
        @endif
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                @yield('page-title', 'Dashboard')
            </h5>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-semibold">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ Auth::user()->name }}
                    </div>
                    <small class="text-muted">
                        {{ ucfirst(Auth::user()->role) }}
                    </small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            </div>

        </header>

        <!-- Konten halaman -->
        @yield('content')

    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
