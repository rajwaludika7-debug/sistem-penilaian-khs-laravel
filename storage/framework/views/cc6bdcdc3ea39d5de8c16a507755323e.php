

<?php $__env->startSection('title', 'Data Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Mahasiswa</h3>
    <p class="text-muted mb-0">Kelola biodata mahasiswa sekaligus akun login peran Mahasiswa.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Mahasiswa</div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.mahasiswa.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?php echo e(old('nim')); ?>" placeholder="Contoh: 231011403591" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Mahasiswa</label>
                        <input type="text" name="nama_mahasiswa" class="form-control" value="<?php echo e(old('nama_mahasiswa')); ?>" placeholder="Nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="mhs2@siakad.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="<?php echo e(old('kelas')); ?>" placeholder="07TPLP001" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Angkatan</label>
                            <input type="number" name="angkatan" class="form-control" value="<?php echo e(old('angkatan', 2023)); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat domisili"><?php echo e(old('alamat')); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Mahasiswa</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Mahasiswa (<?php echo e($mahasiswas->count()); ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Kelas</th>
                                <th>Angkatan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><span class="badge bg-primary"><?php echo e($mhs->nim); ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($mhs->nama_mahasiswa); ?></div>
                                        <small class="text-muted"><?php echo e($mhs->user->email ?? '-'); ?></small>
                                    </td>
                                    <td><?php echo e($mhs->kelas); ?></td>
                                    <td><?php echo e($mhs->angkatan); ?></td>
                                    <td class="text-end">
                                        <form action="<?php echo e(route('admin.mahasiswa.destroy', $mhs)); ?>" method="POST" onsubmit="return confirm('Hapus data mahasiswa ini?')" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/admin/mahasiswa/index.blade.php ENDPATH**/ ?>