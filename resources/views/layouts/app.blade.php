<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Penilaian & KHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #111827;
            color: #e5e7eb;
            flex-shrink: 0;
        }
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid #374151;
            color: #facc15;
        }
        .user-box {
            background-color: #1f2937;
            border-left: 4px solid #facc15;
            padding: 12px 14px;
            margin: 14px;
            border-radius: 6px;
        }
        .sidebar .nav-link {
            color: #d1d5db;
            padding: 10px 18px;
            border-radius: 6px;
            margin: 2px 12px;
            font-size: 0.95rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #facc15;
            color: #111827;
            font-weight: 600;
        }
        .main-content {
            flex-grow: 1;
            padding: 24px;
        }
        @media print {
            .sidebar, .no-print {
                display: none !important;
            }
            .main-content {
                padding: 0 !important;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        <aside class="sidebar d-flex flex-column justify-content-between">
            <div>
                <div class="sidebar-brand">
                    <h6 class="mb-0 fw-bold">SIAKAD • KHS</h6>
                    <small class="text-secondary">Sistem Penilaian Mahasiswa</small>
                </div>

                @auth
                    <div class="user-box">
                        <div class="fw-semibold text-white small">{{ auth()->user()->name }}</div>
                        <span class="badge bg-warning text-dark text-uppercase mt-1">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <ul class="nav flex-column mt-2">
                        {{-- Menu ADMIN --}}
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.dosen.index') }}" class="nav-link {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
                                    Data Dosen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.mahasiswa.index') }}" class="nav-link {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
                                    Data Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.matakuliah.index') }}" class="nav-link {{ request()->routeIs('admin.matakuliah.*') ? 'active' : '' }}">
                                    Data Mata Kuliah
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.kelas.index') }}" class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                                    Kelas & Plotting Dosen
                                </a>
                            </li>
                        @endif

                        {{-- Menu DOSEN --}}
                        @if (auth()->user()->role === 'dosen')
                            <li class="nav-item">
                                <a href="{{ route('dosen.dashboard') }}" class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
                                    Dashboard Dosen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dosen.nilai.index') }}" class="nav-link {{ request()->routeIs('dosen.nilai.*') ? 'active' : '' }}">
                                    Input & Rekap Nilai
                                </a>
                            </li>
                        @endif

                        {{-- Menu MAHASISWA --}}
                        @if (auth()->user()->role === 'mahasiswa')
                            <li class="nav-item">
                                <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                                    Dashboard Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('mahasiswa.khs.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.khs.*') ? 'active' : '' }}">
                                    KHS & Transkrip Nilai
                                </a>
                            </li>
                        @endif
                    </ul>
                @endauth
            </div>

            @auth
                <div class="p-3 border-top border-secondary">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        {{-- Area Konten Utama --}}
        <main class="main-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>