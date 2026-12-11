@extends('layouts.app')

@section('title', 'KHS Mahasiswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <h3 class="fw-bold mb-1">Kartu Hasil Studi (KHS)</h3>
        <p class="text-muted mb-0">Rekap nilai mata kuliah, perhitungan IPS, dan cetak KHS.</p>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-dark fw-semibold">
        Cetak KHS
    </button>
</div>

{{-- Filter Tahun Akademik --}}
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form action="{{ route('mahasiswa.khs.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="tahun_akademik_id" class="form-label fw-semibold">Periode Tahun Akademik</label>
                <select name="tahun_akademik_id" id="tahun_akademik_id" class="form-select">
                    @foreach ($tahunAkademiks as $ta)
                        <option value="{{ $ta->id }}" {{ optional($selectedTahun)->id == $ta->id ? 'selected' : '' }}>
                            {{ $ta->tahun_ajar }} - {{ $ta->semester }} {{ $ta->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-warning text-dark fw-semibold w-100">Tampilkan KHS</button>
            </div>
        </form>
    </div>
</div>

{{-- Lembar KHS --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="text-center border-bottom pb-3 mb-4">
            <h5 class="fw-bold mb-0">KARTU HASIL STUDI (KHS)</h5>
            <small class="text-muted">
                Periode: <strong>{{ $selectedTahun->tahun_ajar ?? '-' }} ({{ $selectedTahun->semester ?? '-' }})</strong>
            </small>
        </div>

        <div class="row mb-4 small">
            <div class="col-md-6">
                <div><strong>Nama Mahasiswa:</strong> {{ $mahasiswa->nama_mahasiswa ?? auth()->user()->name }}</div>
                <div><strong>NIM:</strong> {{ $mahasiswa->nim ?? '-' }}</div>
            </div>
            <div class="col-md-6 text-md-end">
                <div><strong>Kelas:</strong> {{ $mahasiswa->kelas ?? '-' }}</div>
                <div><strong>Angkatan:</strong> {{ $mahasiswa->angkatan ?? '-' }}</div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle small">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th class="text-start">Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                        <th>Bobot</th>
                        <th>SKS × Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nilaiList as $i => $item)
                        @php
                            $sks = $item->kelasPerkuliahan->mataKuliah->sks ?? 0;
                            $mutu = $sks * (float) $item->bobot;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ $item->kelasPerkuliahan->mataKuliah->kode_mk ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->kelasPerkuliahan->mataKuliah->nama_mk ?? '-' }}</div>
                                <small class="text-muted">Dosen: {{ $item->kelasPerkuliahan->dosen->nama_dosen ?? '-' }}</small>
                            </td>
                            <td class="text-center">{{ $sks }}</td>
                            <td class="text-center fw-semibold">{{ number_format($item->nilai_akhir, 2) }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $item->grade }}</span></td>
                            <td class="text-center">{{ number_format($item->bobot, 2) }}</td>
                            <td class="text-center">{{ number_format($mutu, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada nilai KHS pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end small">
            <div class="col-md-5">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="fw-semibold">Total SKS Diambil</td>
                        <td class="text-end fw-bold">{{ $totalSks }} SKS</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Total Bobot × SKS</td>
                        <td class="text-end fw-bold">{{ number_format($totalMutu, 2) }}</td>
                    </tr>
                    <tr class="border-top">
                        <td class="fw-bold fs-6">Indeks Prestasi Semester (IPS)</td>
                        <td class="text-end fw-bold fs-6 text-primary">{{ number_format($ips, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection