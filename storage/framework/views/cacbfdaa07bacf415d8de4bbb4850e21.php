

<?php $__env->startSection('title', 'Data Dosen'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Dosen</h3>
    <p class="text-muted mb-0">Kelola data dosen pengampu sekaligus akun login peran Dosen.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Dosen</div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.dosen.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NIDN</label>
                        <input type="text" name="nidn" class="form-control" value="<?php echo e(old('nidn')); ?>" placeholder="Contoh: 0412088802" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap Dosen</label>
                        <input type="text" name="nama_dosen" class="form-control" value="<?php echo e(old('nama_dosen')); ?>" placeholder="Nama & gelar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="dosen2@siakad.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="<?php echo e(old('no_telepon')); ?>" placeholder="08xxxxxxxxxx">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Dosen</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Dosen (<?php echo e($dosens->count()); ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>NIDN</th>
                                <th>Nama Dosen</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $dosen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo e($dosen->nidn); ?></span></td>
                                    <td class="fw-semibold"><?php echo e($dosen->nama_dosen); ?></td>
                                    <td><?php echo e($dosen->user->email ?? '-'); ?></td>
                                    <td><?php echo e($dosen->no_telepon ?? '-'); ?></td>
                                    <td class="text-end">
                                        <form action="<?php echo e(route('admin.dosen.destroy', $dosen)); ?>" method="POST" onsubmit="return confirm('Hapus data dosen ini?')" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data dosen.</td>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/admin/dosen/index.blade.php ENDPATH**/ ?>