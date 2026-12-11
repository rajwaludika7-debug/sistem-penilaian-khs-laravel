

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Administrator</h3>
    <p class="text-muted mb-0">Kelola data master akademik, mata kuliah, serta plotting kelas perkuliahan.</p>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Dosen</div>
                <h2 class="fw-bold mt-1 mb-0"><?php echo e(\App\Models\Dosen::count()); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa</div>
                <h2 class="fw-bold mt-1 mb-0"><?php echo e(\App\Models\Mahasiswa::count()); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Mata Kuliah</div>
                <h2 class="fw-bold mt-1 mb-0"><?php echo e(\App\Models\MataKuliah::count()); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Kelas Perkuliahan</div>
                <h2 class="fw-bold mt-1 mb-0"><?php echo e(\App\Models\KelasPerkuliahan::count()); ?></h2>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>