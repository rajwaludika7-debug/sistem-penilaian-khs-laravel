<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - Sistem Penilaian & KHS</title>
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
        
        <aside class="sidebar d-flex flex-column justify-content-between">
            <div>
                <div class="sidebar-brand">
                    <h6 class="mb-0 fw-bold">SIAKAD • KHS</h6>
                    <small class="text-secondary">Sistem Penilaian Mahasiswa</small>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <div class="user-box">
                        <div class="fw-semibold text-white small"><?php echo e(auth()->user()->name); ?></div>
                        <span class="badge bg-warning text-dark text-uppercase mt-1">
                            <?php echo e(auth()->user()->role); ?>

                        </span>
                    </div>

                    <ul class="nav flex-column mt-2">
                        
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.dosen.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dosen.*') ? 'active' : ''); ?>">
                                    Data Dosen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.mahasiswa.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.mahasiswa.*') ? 'active' : ''); ?>">
                                    Data Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.matakuliah.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.matakuliah.*') ? 'active' : ''); ?>">
                                    Data Mata Kuliah
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.kelas.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.kelas.*') ? 'active' : ''); ?>">
                                    Kelas & Plotting Dosen
                                </a>
                            </li>
                        <?php endif; ?>

                        
                        <?php if(auth()->user()->role === 'dosen'): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('dosen.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dosen.dashboard') ? 'active' : ''); ?>">
                                    Dashboard Dosen
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('dosen.nilai.index')); ?>" class="nav-link <?php echo e(request()->routeIs('dosen.nilai.*') ? 'active' : ''); ?>">
                                    Input & Rekap Nilai
                                </a>
                            </li>
                        <?php endif; ?>

                        
                        <?php if(auth()->user()->role === 'mahasiswa'): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('mahasiswa.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('mahasiswa.dashboard') ? 'active' : ''); ?>">
                                    Dashboard Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('mahasiswa.khs.index')); ?>" class="nav-link <?php echo e(request()->routeIs('mahasiswa.khs.*') ? 'active' : ''); ?>">
                                    KHS & Transkrip Nilai
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <?php if(auth()->guard()->check()): ?>
                <div class="p-3 border-top border-secondary">
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">
                            Logout
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </aside>

        
        <main class="main-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 small">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/layouts/app.blade.php ENDPATH**/ ?>