<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasPerkuliahan;
use App\Models\Mahasiswa;
use App\Models\NilaiKhs;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $dosen = auth()->user()->dosen;

        $kelasList = KelasPerkuliahan::with(['mataKuliah', 'tahunAkademik'])
            ->when($dosen, function ($query) use ($dosen) {
                $query->where('dosen_id', $dosen->id);
            })
            ->latest()
            ->get();

        $selectedKelas = null;
        $mahasiswas = collect();
        $nilaiMap = collect();

        if ($request->filled('kelas_id')) {
            $selectedKelas = KelasPerkuliahan::with(['mataKuliah', 'tahunAkademik'])
                ->find($request->kelas_id);

            if ($selectedKelas && (!$dosen || $selectedKelas->dosen_id === $dosen->id)) {
                $mahasiswas = Mahasiswa::orderBy('nim')->get();
                $nilaiMap = NilaiKhs::where('kelas_perkuliahan_id', $selectedKelas->id)
                    ->get()
                    ->keyBy('mahasiswa_id');
            } else {
                $selectedKelas = null;
            }
        }

        return view('dosen.nilai.index', compact(
            'kelasList',
            'selectedKelas',
            'mahasiswas',
            'nilaiMap'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_perkuliahan_id' => 'required|exists:kelas_perkuliahan,id',
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'nilai_absensi' => 'required|numeric|min:0|max:100',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $dosen = auth()->user()->dosen;
        $kelas = KelasPerkuliahan::findOrFail($data['kelas_perkuliahan_id']);

        if ($dosen && $kelas->dosen_id !== $dosen->id) {
            abort(403, 'Anda tidak berhak menginput nilai untuk kelas ini.');
        }

        $nilaiAkhir = round(
            (0.10 * $data['nilai_absensi']) +
            (0.20 * $data['nilai_tugas']) +
            (0.30 * $data['nilai_uts']) +
            (0.40 * $data['nilai_uas']),
            2
        );

        [$grade, $bobot] = $this->konversiNilai($nilaiAkhir);

        NilaiKhs::updateOrCreate(
            [
                'kelas_perkuliahan_id' => $data['kelas_perkuliahan_id'],
                'mahasiswa_id' => $data['mahasiswa_id'],
            ],
            [
                'nilai_absensi' => $data['nilai_absensi'],
                'nilai_tugas' => $data['nilai_tugas'],
                'nilai_uts' => $data['nilai_uts'],
                'nilai_uas' => $data['nilai_uas'],
                'nilai_akhir' => $nilaiAkhir,
                'grade' => $grade,
                'bobot' => $bobot,
            ]
        );

        return redirect()
            ->route('dosen.nilai.index', ['kelas_id' => $data['kelas_perkuliahan_id']])
            ->with('success', "Nilai berhasil disimpan! Nilai Akhir: {$nilaiAkhir} (Grade {$grade}, Bobot {$bobot}).");
    }

    protected function konversiNilai(float $nilaiAkhir): array
    {
        if ($nilaiAkhir >= 80) {
            return ['A', 4.00];
        }
        if ($nilaiAkhir >= 70) {
            return ['B', 3.00];
        }
        if ($nilaiAkhir >= 60) {
            return ['C', 2.00];
        }
        if ($nilaiAkhir >= 50) {
            return ['D', 1.00];
        }

        return ['E', 0.00];
    }
}