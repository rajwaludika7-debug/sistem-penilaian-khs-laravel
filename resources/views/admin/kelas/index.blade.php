@extends('layouts.app')

@section('title', 'Kelas & Plotting Dosen')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Kelas Perkuliahan & Plotting Dosen</h3>
    <p class="text-muted mb-0">Hubungkan mata kuliah, dosen pengampu, dan tahun akademik aktif.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Plotting Kelas Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.kelas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tahun Akademik</label>
                        <select name="tahun_akademik_id" class="form-select" required>
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach ($tahunAkademiks as $ta)
                                <option value="{{ $ta->id }}" {{ old('tahun_akademik_id') == $ta->id ? 'selected' : '' }}>
                                    {{ $ta->tahun_ajar }} - {{ $ta->semester }} {{ $ta->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mata Kuliah</label>
                        <select name="mata_kuliah_id" class="form-select" required>
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Dosen Pengampu</label>
                        <select name="dosen_id" class="form-select" required>
                            <option value="">-- Pilih Dosen --</option>
                            @foreach ($dosens as $dsn)
                                <option value="{{ $dsn->id }}" {{ old('dosen_id') == $dsn->id ? 'selected' : '' }}>
                                    {{ $dsn->nidn }} - {{ $dsn->nama_dosen }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" placeholder="Contoh: 07TPLP001" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Kelas</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Kelas Perkuliahan ({{ $kelasList->count() }})</div>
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
                            @forelse ($kelasList as $index => $kls)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-dark text-warning">{{ $kls->nama_kelas }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $kls->mataKuliah->nama_mk ?? '-' }}</div>
                                        <small class="text-muted">{{ $kls->mataKuliah->kode_mk ?? '' }} ({{ $kls->mataKuliah->sks ?? 0 }} SKS)</small>
                                    </td>
                                    <td>{{ $kls->dosen->nama_dosen ?? '-' }}</td>
                                    <td>
                                        <small>{{ $kls->tahunAkademik->tahun_ajar ?? '-' }} ({{ $kls->tahunAkademik->semester ?? '' }})</small>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.kelas.destroy', $kls) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada kelas perkuliahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection