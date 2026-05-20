<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Absensi;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // 1. HALAMAN DAFTAR KELAS
    public function index()
    {
        $user = Auth::guard('guru')->user();

        // 🚀 JIKA WALI KELAS: Langsung lempar ke kelasnya sendiri
        if ($user->role == 'wali_kelas' && $user->id_kelas_wali) {
            return redirect()->route('absensi.input', $user->id_kelas_wali);
        }

        // 🚀 JIKA GURU MAPEL: Wajib pakai session kelas yang dipilih
        if ($user->role == 'guru_mapel') {
            if (session('id_kelas_aktif')) {
                return redirect()->route('absensi.input', session('id_kelas_aktif'));
            } else {
                return redirect()->route('guru.pilih-kelas')->with('error', 'Akses Terkunci! Pilih kelas terlebih dahulu ya, Gus.');
            }
        }

        // 👑 JIKA ADMIN: Bisa lihat semua kelas (🚀 SUDAH DIRAPIKAN SESUAI ABJAD)
        $data_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('guru.absensi.index', compact('data_kelas'));
    }

    // 2. HALAMAN INPUT ABSEN (Tarik data siswa & absensi hari ini)
    public function input($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        
        // Proteksi: Guru Mapel dilarang nembak URL kelas lain lewat browser
        $user = Auth::guard('guru')->user();
        if ($user->role == 'guru_mapel' && session('id_kelas_aktif') != $kelas_id) {
            return redirect()->route('guru.dashboard')->with('error', 'Gus, kamu cuma boleh absen kelas yang kamu pilih tadi!');
        }
        
        // Ambil daftar siswa di kelas tersebut (Sudah rapi sesuai abjad nama siswa)
        $data_siswa = Siswa::where('kelas', 'LIKE', '%'.$kelas->nama_kelas.'%')
                            ->orderBy('nama_siswa', 'ASC')
                            ->get(); 
        
        // Ambil semua data absen HARI INI untuk kelas ini, jadikan NIS sebagai kunci panggilannya
        $absen_hari_ini = Absensi::where('tanggal', Carbon::today())
                                 ->where('kelas_id', $kelas_id)
                                 ->get()
                                 ->keyBy('nis'); 
        
        $tanggal = Carbon::now()->translatedFormat('d F Y'); 
        
        // Cek apakah sudah ada data masuk dari siswa atau guru sebelumnya
        $sudah_absen = $absen_hari_ini->isNotEmpty();

        return view('guru.absensi.input', compact('kelas', 'data_siswa', 'tanggal', 'sudah_absen', 'absen_hari_ini'));
    }

    // 3. PROSES SIMPAN ABSENSI (Oleh Guru - Mode Timpa/Update)
    public function simpan(Request $request)
    {
        $request->validate([
            'status' => 'required|array', 
            'kelas_id' => 'required'
        ]);

        foreach ($request->status as $nis => $status_absen) {
            // 🚀 KUNCI SINKRONISASI SISWA & GURU: updateOrCreate
            Absensi::updateOrCreate(
                [
                    // Yang dicari: NIS ini dan Tanggal hari ini
                    'nis' => $nis,
                    'tanggal' => Carbon::today(), 
                ],
                [
                    // Yang diupdate/dibuat:
                    'kelas_id' => $request->kelas_id,
                    'status' => $status_absen,
                ]
            );
        }

        return redirect()->back()->with('success', 'Data absensi kelas ini berhasil diamankan!');
    }

    // 4. LIHAT REKAP ABSENSI
    public function rekap($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        
        $data_absensi = Absensi::with('siswa') 
                               ->where('kelas_id', $kelas_id)
                               ->where('tanggal', Carbon::today())
                               ->get();

        return view('guru.absensi.rekap', compact('kelas', 'data_absensi'));
    }
}