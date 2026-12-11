@extends('layouts.app')

@section('title', 'Input & Rekap Nilai')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Input & Rekap Nilai Mahasiswa</h3>
    <p class="text-muted mb-0">
        Bobot penilaian: <strong>Absensi (10%)</strong> + <strong>Tugas (20%)</strong> + <strong>UTS (30%)</strong> + <strong>UAS (40%)</strong>.
    </p>
</div>

{{-- Pilih Kelas --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('dosen.nilai.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label for="kelas_id" class="form-label fw-semibold">Pilih Kelas Perkuliahan</label>
                <select name="kelas_id" id="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas yang Diampu --</option>
                    @foreach ($kelasList as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                            [{{ $kls->nama_kelas }}] {{ $kls->mataKuliah->kode_mk ?? '' }} - {{ $kls->mataKuliah->nama_mk ?? '' }}
                            ({{ $kls->mataKuliah->sks ?? 0 }} SKS • {{ $kls->tahunAkademik->tahun_ajar ?? '' }} {{ $kls->tahunAkademik->semester ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-dark w-100 fw-semibold">Tampilkan Mahasiswa</button>
            </div>
        </form>
    </div>
</div>

@if ($selectedKelas)
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-warning d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $selectedKelas->mataKuliah->nama_mk }}</strong>
                <span class="badge bg-warning text-dark ms-2">Kelas {{ $selectedKelas->nama_kelas }}</span>
            </div>
            <small>{{ $selectedKelas->mataKuliah->sks }} SKS</small>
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
                        @forelse ($mahasiswas as $idx => $mhs)
                            @php
                                $existing = $nilaiMap->get($mhs->id);
                                $formId = 'form-nilai-' . $mhs->id;
                            @endphp
                            <tr>
                                <td class="text-center">{{ $idx + 1 }}</td>
                                <td class="text-center fw-semibold">{{ $mhs->nim }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $mhs->nama_mahasiswa }}</div>
                                    <span class="text-muted">Kelas {{ $mhs->kelas }}</span>
                                </td>
                                <td>
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100"
                                        name="nilai_absensi" class="form-control form-control-sm text-center"
                                        value="{{ old('nilai_absensi', $existing->nilai_absensi ?? 0) }}" required>
                                </td>
                                <td>
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100"
                                        name="nilai_tugas" class="form-control form-control-sm text-center"
                                        value="{{ old('nilai_tugas', $existing->nilai_tugas ?? 0) }}" required>
                                </td>
                                <td>
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100"
                                        name="nilai_uts" class="form-control form-control-sm text-center"
                                        value="{{ old('nilai_uts', $existing->nilai_uts ?? 0) }}" required>
                                </td>
                                <td>
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100"
                                        name="nilai_uas" class="form-control form-control-sm text-center"
                                        value="{{ old('nilai_uas', $existing->nilai_uas ?? 0) }}" required>
                                </td>
                                <td class="text-center fw-bold">
                                    {{ $existing ? number_format($existing->nilai_akhir, 2) : '-' }}
                                </td>
                                <td class="text-center">
                                    @if ($existing)
                                        <span class="badge bg-primary">{{ $existing->grade }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $existing ? number_format($existing->bobot, 2) : '-' }}
                                </td>
                                <td class="text-center">
                                    <form id="{{ $formId }}" action="{{ route('dosen.nilai.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="kelas_perkuliahan_id" value="{{ $selectedKelas->id }}">
                                        <input type="hidden" name="mahasiswa_id" value="{{ $mhs->id }}">
                                        <button type="submit" class="btn btn-sm btn-success w-100 fw-semibold">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">Belum ada data mahasiswa terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@elseif (request()->filled('kelas_id'))
    <div class="alert alert-warning">Kelas tidak ditemukan atau bukan kelas yang Anda ampu.</div>
@endif
@endsection