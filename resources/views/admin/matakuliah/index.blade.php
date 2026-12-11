@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Data Mata Kuliah</h3>
    <p class="text-muted mb-0">Kelola daftar mata kuliah, bobot SKS, dan semester paket.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-warning fw-semibold">Tambah Mata Kuliah</div>
            <div class="card-body">
                <form action="{{ route('admin.matakuliah.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Mata Kuliah</label>
                        <input type="text" name="kode_mk" class="form-control" value="{{ old('kode_mk') }}" placeholder="Contoh: 22TIF0433" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk') }}" placeholder="Pemrograman Web 2" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">SKS</label>
                            <input type="number" name="sks" min="1" max="8" class="form-control" value="{{ old('sks', 3) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Semester Paket</label>
                            <input type="number" name="semester_paket" min="1" max="8" class="form-control" value="{{ old('semester_paket', 7) }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Simpan Mata Kuliah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Mata Kuliah ({{ $mataKuliahs->count() }})</div>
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
                            @forelse ($mataKuliahs as $index => $mk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><code>{{ $mk->kode_mk }}</code></td>
                                    <td class="fw-semibold">{{ $mk->nama_mk }}</td>
                                    <td>{{ $mk->sks }} SKS</td>
                                    <td>Semester {{ $mk->semester_paket }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.matakuliah.destroy', $mk) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data mata kuliah.</td>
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