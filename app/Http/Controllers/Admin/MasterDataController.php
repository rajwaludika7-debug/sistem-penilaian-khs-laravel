<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\KelasPerkuliahan;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasterDataController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalDosen' => Dosen::count(),
            'totalMahasiswa' => Mahasiswa::count(),
            'totalMataKuliah' => MataKuliah::count(),
            'totalKelas' => KelasPerkuliahan::count(),
        ]);
    }

    // --- DOSEN ---
    public function indexDosen()
    {
        $dosens = Dosen::with('user')->latest()->get();
        return view('admin.dosen.index', compact('dosens'));
    }

    public function storeDosen(Request $request)
    {
        $data = $request->validate([
            'nidn' => 'required|string|max:30|unique:dosen,nidn',
            'nama_dosen' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama_dosen'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'nidn' => $data['nidn'],
                'nama_dosen' => $data['nama_dosen'],
                'no_telepon' => $data['no_telepon'] ?? null,
            ]);
        });

        return back()->with('success', 'Data dosen dan akun login berhasil ditambahkan.');
    }

    public function destroyDosen(Dosen $dosen)
    {
        DB::transaction(function () use ($dosen) {
            $user = $dosen->user;
            $dosen->delete();
            if ($user) {
                $user->delete();
            }
        });

        return back()->with('success', 'Data dosen berhasil dihapus.');
    }

    // --- MAHASISWA ---
    public function indexMahasiswa()
    {
        $mahasiswas = Mahasiswa::with('user')->latest()->get();
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function storeMahasiswa(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:30|unique:mahasiswa,nim',
            'nama_mahasiswa' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'kelas' => 'required|string|max:20',
            'angkatan' => 'required|digits:4',
            'alamat' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama_mahasiswa'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama_mahasiswa' => $data['nama_mahasiswa'],
                'kelas' => $data['kelas'],
                'angkatan' => $data['angkatan'],
                'alamat' => $data['alamat'] ?? null,
            ]);
        });

        return back()->with('success', 'Data mahasiswa dan akun login berhasil ditambahkan.');
    }

    public function destroyMahasiswa(Mahasiswa $mahasiswa)
    {
        DB::transaction(function () use ($mahasiswa) {
            $user = $mahasiswa->user;
            $mahasiswa->delete();
            if ($user) {
                $user->delete();
            }
        });

        return back()->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    // --- MATA KULIAH ---
    public function indexMataKuliah()
    {
        $mataKuliahs = MataKuliah::orderBy('semester_paket')->orderBy('kode_mk')->get();
        return view('admin.matakuliah.index', compact('mataKuliahs'));
    }

    public function storeMataKuliah(Request $request)
    {
        $data = $request->validate([
            'kode_mk' => 'required|string|max:20|unique:mata_kuliah,kode_mk',
            'nama_mk' => 'required|string|max:120',
            'sks' => 'required|integer|min:1|max:8',
            'semester_paket' => 'required|integer|min:1|max:8',
        ]);

        MataKuliah::create($data);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function destroyMataKuliah(MataKuliah $matakuliah)
    {
        $matakuliah->delete();
        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }

    // --- KELAS PERKULIAHAN ---
    public function indexKelas()
    {
        $kelasList = KelasPerkuliahan::with(['mataKuliah', 'dosen', 'tahunAkademik'])->latest()->get();
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        $dosens = Dosen::orderBy('nama_dosen')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('id')->get();

        return view('admin.kelas.index', compact('kelasList', 'mataKuliahs', 'dosens', 'tahunAkademiks'));
    }

    public function storeKelas(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'nama_kelas' => 'required|string|max:20',
        ]);

        KelasPerkuliahan::create($data);

        return back()->with('success', 'Kelas perkuliahan berhasil dibuat.');
    }

    public function destroyKelas(KelasPerkuliahan $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas perkuliahan berhasil dihapus.');
    }
}