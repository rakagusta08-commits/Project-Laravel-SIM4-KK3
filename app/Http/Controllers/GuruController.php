<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru; 
use App\Models\Kelas; 

class GuruController extends Controller
{
    // 1. Tampilkan Daftar Guru
    public function index()
    {
        $data_guru = Guru::all();
        return view('guru.data_guru.index', compact('data_guru'));
    }

    // 2. Tampilkan Form Tambah Guru
    public function create()
    {
        return view('guru.data_guru.create');
    }

    // 3. Simpan Guru Baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:gurus,nip',
            'nama_guru' => 'required',
            'password' => 'required|min:6',
        ]);

        Guru::create([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'mata_pelajaran' => $request->mata_pelajaran ?? '-',
            'password' => bcrypt($request->password), 
        ]);

        return redirect()->route('guru.index')->with('success', 'Berhasil menambahkan guru baru!');
    }

    // 4. Menampilkan Form Edit Guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('guru.data_guru.edit', compact('guru'));
    }

    // 5. Memproses Perubahan Data Guru (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|unique:gurus,nip,'.$id,
            'nama_guru' => 'required',
            'mata_pelajaran' => 'required',
        ]);

        $guru = Guru::findOrFail($id);
        $guru->update([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'mata_pelajaran' => $request->mata_pelajaran,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    // 6. Menghapus Data Guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil dihapus!');
    }

    // ==========================================================
    // 🚀 FITUR KELOLA KELAS AKTIF (KONSEP GUSTAVO)
    // ==========================================================

    /**
     * Menampilkan halaman daftar kelas (Pintu Masuk)
     */
    public function pilihKelas() 
    {
        // 🚀 SUDAH DIPERBAIKI: Diurutkan sesuai abjad A-Z (RPL 1, RPL 2, RPL 3, dst.)
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get(); 
        return view('guru.pilih-kelas', compact('kelas'));
    }

    /**
     * Mengunci kelas ke dalam Session
     */
    public function setKelas($id) 
    {
        $kelas = Kelas::findOrFail($id);
        
        session(['id_kelas_aktif' => $id]);
        session(['nama_kelas_aktif' => $kelas->nama_kelas]);

        return redirect()->route('guru.dashboard')->with('success', 'Berhasil masuk ke Kelas ' . $kelas->nama_kelas);
    }

    /**
     * ⚠️ FUNGSI BARU: Keluar Kelas tanpa Logout
     * Ini untuk memproses tombol "Ganti Kelas"
     */
    public function keluarKelas()
    {
        // Menghapus data kelas dari session
        session()->forget(['id_kelas_aktif', 'nama_kelas_aktif']);

        // Mengembalikan guru ke halaman pilih kelas
        return redirect()->route('guru.pilih-kelas')->with('success', 'Silakan pilih kelas yang benar.');
    }
}