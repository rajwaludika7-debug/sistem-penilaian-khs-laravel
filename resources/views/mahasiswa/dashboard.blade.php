@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
@php
    $mhs = auth()->user()->mahasiswa;
@endphp

<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Mahasiswa</h3>
    <p class="text-muted mb-0">
        Selamat datang, <strong>{{ $mhs->nama_mahasiswa ?? auth()->user()->name }}</strong>
        @if($mhs)
            • NIM: <strong>{{ $mhs->nim }}</strong> • Kelas: <strong>{{ $mhs->kelas }}</strong>
        @endif
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-2">Kartu Hasil Studi (KHS)</h6>
        <p class="text-muted small mb-3">Pantau rekap nilai mata kuliah, Indeks Prestasi Semester (IPS), serta cetak KHS resmi.</p>
        <a href="{{ route('mahasiswa.khs.index') }}" class="btn btn-dark btn-sm">Lihat & Cetak KHS</a>
    </div>
</div>
@endsection