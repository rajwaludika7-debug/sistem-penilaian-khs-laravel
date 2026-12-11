

<?php $__env->startSection('title', 'Kelas & Plotting Dosen'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Kelas Perkuliahan & Plotting Dosen</h3>
    <p class="text-muted mb-0">Hubungkan mata kuliah, dosen pengampu, dan tahun akademik aktif.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Plotting Kelas Baru</div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.kelas.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tahun Akademik</label>
                        <select name="tahun_akademik_id" class="form-select" required>
                            <option value="">-- Pilih Tahun Akademik --</option>
                            <?php $__currentLoopData = $tahunAkademiks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ta->id); ?>" <?php echo e(old('tahun_akademik_id') == $ta->id ? 'selected' : ''); ?>>
                                    <?php echo e($ta->tahun_ajar); ?> - <?php echo e($ta->semester); ?> <?php echo e($ta->is_active ? '(Aktif)' : ''); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mata Kuliah</label>
                        <select name="mata_kuliah_id" class="form-select" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            <?php $__currentLoopData = $mataKuliahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($mk->id); ?>" <?php echo e(old('mata_kuliah_id') == $mk->id ? 'selected' : ''); ?>>
                                    <?php echo e($mk->kode_mk); ?> - <?php echo e($mk->nama_mk); ?> (<?php echo e($mk->sks); ?> SKS)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dosen Pengampu</label>
                        <select name="dosen_id" class="form-select" required>
                            <option value="">-- Pilih Dosen --</option>
                            <?php $__currentLoopData = $dosens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dsn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dsn->id); ?>" <?php echo e(old('dosen_id') == $dsn->id ? 'selected' : ''); ?>>
                                    <?php echo e($dsn->nidn); ?> - <?php echo e($dsn->nama_dosen); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" value="<?php echo e(old('nama_kelas')); ?>" placeholder="Contoh: 07TPLP001" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Kelas</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Kelas Perkuliahan (<?php echo e($kelasList->count()); ?>)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Kelas</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Periode</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><span class="badge bg-dark text-warning"><?php echo e($kls->nama_kelas); ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($kls->mataKuliah->nama_mk ?? '-'); ?></div>
                                        <small class="text-muted"><?php echo e($kls->mataKuliah->kode_mk ?? ''); ?> (<?php echo e($kls->mataKuliah->sks ?? 0); ?> SKS)</small>
                                    </td>
                                    <td><?php echo e($kls->dosen->nama_dosen ?? '-'); ?></td>
                                    <td>
                                        <small><?php echo e($kls->tahunAkademik->tahun_ajar ?? '-'); ?> (<?php echo e($kls->tahunAkademik->semester ?? ''); ?>)</small>
                                    </td>
                                    <td class="text-end">
                                        <form action="<?php echo e(route('admin.kelas.destroy', $kls)); ?>" method="POST" onsubmit="return confirm('Hapus kelas ini?')" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada kelas perkuliahan.</td>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/admin/kelas/index.blade.php ENDPATH**/ ?>