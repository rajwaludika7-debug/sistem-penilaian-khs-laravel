

<?php $__env->startSection('title', 'Dashboard Dosen'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Dosen</h3>
    <p class="text-muted mb-0">Selamat datang, <strong><?php echo e(auth()->user()->name); ?></strong>. Silakan kelola penilaian mahasiswa pada kelas yang diampu.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-2">Akses Cepat</h6>
        <p class="text-muted small mb-3">Input nilai Absensi (10%), Tugas (20%), UTS (30%), dan UAS (40%). Nilai Akhir, Grade, dan Bobot otomatis terhitung.</p>
        <a href="<?php echo e(route('dosen.nilai.index')); ?>" class="btn btn-dark btn-sm">Buka Modul Penilaian</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/dosen/dashboard.blade.php ENDPATH**/ ?>