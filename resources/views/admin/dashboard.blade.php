@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Administrator</h3>
    <p class="text-muted mb-0">Kelola data master akademik, mata kuliah, serta plotting kelas perkuliahan.</p>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Dosen</div>
                <h2 class="fw-bold mt-1 mb-0">{{ \App\Models\Dosen::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa</div>
                <h2 class="fw-bold mt-1 mb-0">{{ \App\Models\Mahasiswa::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Mata Kuliah</div>
                <h2 class="fw-bold mt-1 mb-0">{{ \App\Models\MataKuliah::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Kelas Perkuliahan</div>
                <h2 class="fw-bold mt-1 mb-0">{{ \App\Models\KelasPerkuliahan::count() }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection