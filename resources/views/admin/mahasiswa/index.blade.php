@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Mahasiswa</h3>
    <p class="text-muted mb-0">Kelola biodata mahasiswa sekaligus akun login peran Mahasiswa.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Mahasiswa</div>
            <div class="card-body">
                <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NIM</label>
                        <input type="text" name="nim" class="form-control" value="{{ old('nim') }}" placeholder="Contoh: 231011403591" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Mahasiswa</label>
                        <input type="text" name="nama_mahasiswa" class="form-control" value="{{ old('nama_mahasiswa') }}" placeholder="Nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="mhs2@siakad.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="{{ old('kelas') }}" placeholder="07TPLP001" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Angkatan</label>
                            <input type="number" name="angkatan" class="form-control" value="{{ old('angkatan', 2023) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat domisili">{{ old('alamat') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Mahasiswa</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Mahasiswa ({{ $mahasiswas->count() }})</div>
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
                            @forelse ($mahasiswas as $index => $mhs)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-primary">{{ $mhs->nim }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $mhs->nama_mahasiswa }}</div>
                                        <small class="text-muted">{{ $mhs->user->email ?? '-' }}</small>
                                    </td>
                                    <td>{{ $mhs->kelas }}</td>
                                    <td>{{ $mhs->angkatan }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.mahasiswa.destroy', $mhs) }}" method="POST" onsubmit="return confirm('Hapus data mahasiswa ini?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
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