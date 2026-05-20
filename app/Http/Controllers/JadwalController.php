<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    // 1. Tampilkan semua jadwal di sisi Admin/Guru
    public function index()
    {
        // 🚀 AMBIL NAMA KELAS YANG LAGI AKTIF DI SESSION
        $nama_kelas = session('nama_kelas_aktif');

        // Siapkan kerangka pencarian jadwal
        $query = Jadwal::orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                       ->orderBy('jam_mulai', 'asc'); // 🚀 Biar urut dari jam pagi ke sore

        // 🚀 PASANG SARINGAN: Kalau ada kelas yang dipilih, tampilkan jadwal kelas itu aja!
        if ($nama_kelas) {
            $query->where('kelas', 'LIKE', '%' . $nama_kelas . '%');
        }

        $jadwals = $query->get();
        return view('guru.jadwal.index', compact('jadwals', 'nama_kelas'));
    }

    // 2. Form Tambah Jadwal (Sisi Guru)
    public function create()
    {
        // 🚀 Urutkan pilihan dropdown kelas sesuai abjad A-Z
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get(); 
        return view('guru.jadwal.create', compact('data_kelas'));
    }

    // 3. Simpan Jadwal Baru (Sisi Guru)
    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'mata_pelajaran' => 'required',
            'kelas' => 'required',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    // 4. Menghapus Jadwal (Sisi Guru)
    public function destroy($id)
    {
        Jadwal::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus!');
    }

    // 5. Tampilkan jadwal khusus untuk SISWA yang login
    public function siswaIndex()
    {
        // Ambil data siswa yang sedang login lewat guard siswa
        $siswa = Auth::guard('siswa')->user();

        // Ambil jadwal yang HANYA untuk kelas siswa tersebut
        $jadwal = Jadwal::where('kelas', $siswa->kelas)
                         ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                         ->orderBy('jam_mulai', 'asc') // 🚀 Biar urut dari jam pagi ke sore juga buat siswa
                         ->get();

        return view('siswa.jadwal', compact('jadwal', 'siswa'));
    }

    // 6. Form Edit Jadwal
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        // 🚀 Urutkan pilihan dropdown kelas sesuai abjad A-Z
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get(); 
        return view('guru.jadwal.edit', compact('jadwal', 'data_kelas'));
    }

    // 7. Proses Update Jadwal ke Database
    public function update(Request $request, $id)
    {
        $request->validate([
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'mata_pelajaran' => 'required',
            'kelas' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }
}