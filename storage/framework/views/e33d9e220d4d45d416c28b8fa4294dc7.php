

<?php $__env->startSection('title', 'Input & Rekap Nilai'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3 class="fw-bold mb-1">Input & Rekap Nilai Mahasiswa</h3>
    <p class="text-muted mb-0">
        Bobot penilaian: <strong>Absensi (10%)</strong> + <strong>Tugas (20%)</strong> + <strong>UTS (30%)</strong> + <strong>UAS (40%)</strong>.
    </p>
</div>


<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('dosen.nilai.index')); ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label for="kelas_id" class="form-label fw-semibold">Pilih Kelas Perkuliahan</label>
                <select name="kelas_id" id="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas yang Diampu --</option>
                    <?php $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kls->id); ?>" <?php echo e(request('kelas_id') == $kls->id ? 'selected' : ''); ?>>
                            [<?php echo e($kls->nama_kelas); ?>] <?php echo e($kls->mataKuliah->kode_mk ?? ''); ?> - <?php echo e($kls->mataKuliah->nama_mk ?? ''); ?>

                            (<?php echo e($kls->mataKuliah->sks ?? 0); ?> SKS • <?php echo e($kls->tahunAkademik->tahun_ajar ?? ''); ?> <?php echo e($kls->tahunAkademik->semester ?? ''); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Tampilkan Mahasiswa</button>
            </div>
        </form>
    </div>
</div>

<?php if($selectedKelas): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-warning d-flex justify-content-between align-items-center">
            <div>
                <strong><?php echo e($selectedKelas->mataKuliah->nama_mk); ?></strong>
                <span class="badge bg-warning text-dark ms-2">Kelas <?php echo e($selectedKelas->nama_kelas); ?></span>
            </div>
            <small><?php echo e($selectedKelas->mataKuliah->sks); ?> SKS</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 small">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 4%">#</th>
                            <th style="width: 11%">NIM</th>
                            <th class="text-start" style="width: 18%">Nama Mahasiswa</th>
                            <th style="width: 9%">Absen</th>
                            <th style="width: 9%">Tugas</th>
                            <th style="width: 9%">UTS</th>
                            <th style="width: 9%">UAS</th>
                            <th style="width: 9%">Akhir</th>
                            <th style="width: 7%">Grade</th>
                            <th style="width: 7%">Bobot</th>
                            <th style="width: 11%">Simpan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $existing = $nilaiMap->get($mhs->id);
                                $formId = 'form-nilai-' . $mhs->id;
                            ?>
                            <tr>
                                <td class="text-center"><?php echo e($idx + 1); ?></td>
                                <td class="text-center fw-semibold"><?php echo e($mhs->nim); ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo e($mhs->nama_mahasiswa); ?></div>
                                    <span class="text-muted">Kelas <?php echo e($mhs->kelas); ?></span>
                                </td>
                                <td>
                                    <input form="<?php echo e($formId); ?>" type="number" step="0.01" min="0" max="100"
                                        name="nilai_absensi" class="form-control form-control-sm text-center"
                                        value="<?php echo e(old('nilai_absensi', $existing->nilai_absensi ?? 0)); ?>" required>
                                </td>
                                <td>
                                    <input form="<?php echo e($formId); ?>" type="number" step="0.01" min="0" max="100"
                                        name="nilai_tugas" class="form-control form-control-sm text-center"
                                        value="<?php echo e(old('nilai_tugas', $existing->nilai_tugas ?? 0)); ?>" required>
                                </td>
                                <td>
                                    <input form="<?php echo e($formId); ?>" type="number" step="0.01" min="0" max="100"
                                        name="nilai_uts" class="form-control form-control-sm text-center"
                                        value="<?php echo e(old('nilai_uts', $existing->nilai_uts ?? 0)); ?>" required>
                                </td>
                                <td>
                                    <input form="<?php echo e($formId); ?>" type="number" step="0.01" min="0" max="100"
                                        name="nilai_uas" class="form-control form-control-sm text-center"
                                        value="<?php echo e(old('nilai_uas', $existing->nilai_uas ?? 0)); ?>" required>
                                </td>
                                <td class="text-center fw-bold">
                                    <?php echo e($existing ? number_format($existing->nilai_akhir, 2) : '-'); ?>

                                </td>
                                <td class="text-center">
                                    <?php if($existing): ?>
                                        <span class="badge bg-primary"><?php echo e($existing->grade); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php echo e($existing ? number_format($existing->bobot, 2) : '-'); ?>

                                </td>
                                <td class="text-center">
                                    <form id="<?php echo e($formId); ?>" action="<?php echo e(route('dosen.nilai.store')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="kelas_perkuliahan_id" value="<?php echo e($selectedKelas->id); ?>">
                                        <input type="hidden" name="mahasiswa_id" value="<?php echo e($mhs->id); ?>">
                                        <button type="submit" class="btn btn-sm btn-success w-100 fw-semibold">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">Belum ada data mahasiswa terdaftar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php elseif(request()->filled('kelas_id')): ?>
    <div class="alert alert-warning">Kelas tidak ditemukan atau bukan kelas yang Anda ampu.</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/dosen/nilai/index.blade.php ENDPATH**/ ?>