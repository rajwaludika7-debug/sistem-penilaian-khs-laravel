@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Dosen</h3>
    <p class="text-muted mb-0">Kelola data dosen pengampu sekaligus akun login peran Dosen.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Dosen</div>
            <div class="card-body">
                <form action="{{ route('admin.dosen.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NIDN</label>
                        <input type="text" name="nidn" class="form-control" value="{{ old('nidn') }}" placeholder="Contoh: 0412088802" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap Dosen</label>
                        <input type="text" name="nama_dosen" class="form-control" value="{{ old('nama_dosen') }}" placeholder="Nama & gelar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="dosen2@siakad.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Dosen</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Dosen ({{ $dosens->count() }})</div>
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
                            @forelse ($dosens as $index => $dosen)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary">{{ $dosen->nidn }}</span></td>
                                    <td class="fw-semibold">{{ $dosen->nama_dosen }}</td>
                                    <td>{{ $dosen->user->email ?? '-' }}</td>
                                    <td>{{ $dosen->no_telepon ?? '-' }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.dosen.destroy', $dosen) }}" method="POST" onsubmit="return confirm('Hapus data dosen ini?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data dosen.</td>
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