

<?php $__env->startSection('title', 'Dashboard Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $mhs = auth()->user()->mahasiswa;
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Mahasiswa</h3>
    <p class="text-muted mb-0">
        Selamat datang, <strong><?php echo e($mhs->nama_mahasiswa ?? auth()->user()->name); ?></strong>
        <?php if($mhs): ?>
            • NIM: <strong><?php echo e($mhs->nim); ?></strong> • Kelas: <strong><?php echo e($mhs->kelas); ?></strong>
        <?php endif; ?>
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-2">Kartu Hasil Studi (KHS)</h6>
        <p class="text-muted small mb-3">Pantau rekap nilai mata kuliah, Indeks Prestasi Semester (IPS), serta cetak KHS resmi.</p>
        <a href="<?php echo e(route('mahasiswa.khs.index')); ?>" class="btn btn-dark btn-sm">Lihat & Cetak KHS</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/mahasiswa/dashboard.blade.php ENDPATH**/ ?>