

<?php $__env->startSection('title', 'Data Mata Kuliah'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Mata Kuliah</h3>
    <p class="text-muted mb-0">Kelola daftar mata kuliah, bobot SKS, dan semester paket.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Mata Kuliah</div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.matakuliah.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Mata Kuliah</label>
                        <input type="text" name="kode_mk" class="form-control" value="<?php echo e(old('kode_mk')); ?>" placeholder="Contoh: 22TIF0433" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" class="form-control" value="<?php echo e(old('nama_mk')); ?>" placeholder="Pemrograman Web 2" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">SKS</label>
                            <input type="number" name="sks" min="1" max="8" class="form-control" value="<?php echo e(old('sks', 3)); ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Semester Paket</label>
                            <input type="number" name="semester_paket" min="1" max="8" class="form-control" value="<?php echo e(old('semester_paket', 7)); ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Mata Kuliah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Mata Kuliah (<?php echo e($mataKuliahs->count()); ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Semester</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $mataKuliahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><code><?php echo e($mk->kode_mk); ?></code></td>
                                    <td class="fw-semibold"><?php echo e($mk->nama_mk); ?></td>
                                    <td><?php echo e($mk->sks); ?> SKS</td>
                                    <td>Semester <?php echo e($mk->semester_paket); ?></td>
                                    <td class="text-end">
                                        <form action="<?php echo e(route('admin.matakuliah.destroy', $mk)); ?>" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?')" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data mata kuliah.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/admin/matakuliah/index.blade.php ENDPATH**/ ?>