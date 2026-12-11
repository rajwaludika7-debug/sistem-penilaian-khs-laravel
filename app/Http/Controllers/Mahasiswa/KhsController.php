<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\NilaiKhs;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class KhsController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $tahunAkademiks = TahunAkademik::orderByDesc('id')->get();

        $selectedTahunId = $request->input('tahun_akademik_id')
            ?? optional($tahunAkademiks->firstWhere('is_active', true))->id
            ?? optional($tahunAkademiks->first())->id;

        $nilaiList = collect();
        $totalSks = 0;
        $totalMutu = 0;
        $ips = 0.00;

        if ($mahasiswa && $selectedTahunId) {
            $nilaiList = NilaiKhs::with(['kelasPerkuliahan.mataKuliah', 'kelasPerkuliahan.dosen', 'kelasPerkuliahan.tahunAkademik'])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->whereHas('kelasPerkuliahan', function ($query) use ($selectedTahunId) {
                    $query->where('tahun_akademik_id', $selectedTahunId);
                })
                ->get();

            foreach ($nilaiList as $item) {
                $sks = $item->kelasPerkuliahan->mataKuliah->sks ?? 0;
                $mutu = $sks * (float) $item->bobot;
                $totalSks += $sks;
                $totalMutu += $mutu;
            }

            if ($totalSks > 0) {
                $ips = round($totalMutu / $totalSks, 2);
            }
        }

        $selectedTahun = $tahunAkademiks->firstWhere('id', (int) $selectedTahunId);

        return view('mahasiswa.khs.index', compact(
            'mahasiswa',
            'tahunAkademiks',
            'selectedTahun',
            'nilaiList',
            'totalSks',
            'totalMutu',
            'ips'
        ));
    }
}