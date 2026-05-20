@extends('layouts.master')

@section('title', 'Tugas Kelas - SIM SEKOLAH')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --student-grad: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
    }
    body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
    .fade-in { animation: fadeIn 0.6s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .card-pro { 
        border: none; 
        border-radius: 20px; 
        transition: all 0.3s ease;
    }
    .card-pro:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    
    .task-icon {
        width: 50px; height: 50px;
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }
</style>

<div class="container-fluid py-4 fade-in">
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success rounded-pill border-0 shadow-sm mb-4 animate__animated animate__bounceIn">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 text-white" style="background: var(--student-grad); border-radius: 25px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1"><i class="fas fa-laptop-code me-2"></i>Daftar Tugas Kelas</h2>
                        <p class="mb-0 opacity-75">Kerjakan tugasmu tepat waktu untuk mendapatkan nilai maksimal!</p>
                    </div>
                    <div class="d-none d-md-block bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="fas fa-book-open fa-3x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- LIST TUGAS --}}
    <div class="row g-4">
        @forelse($data_tugas as $tugas)
            @php
                // Logika Cerdas untuk Cek Deadline
                $deadline = \Carbon\Carbon::parse($tugas->deadline);
                $sekarang = \Carbon\Carbon::now();
                $sisa_hari = $sekarang->diffInDays($deadline, false); 
                
                // Menentukan warna badge berdasarkan sisa waktu
                if ($sisa_hari < 0) {
                    $badge_color = 'bg-danger';
                    $status_text = 'Terlambat';
                } elseif ($sisa_hari <= 2) {
                    $badge_color = 'bg-warning text-dark';
                    $status_text = 'Segera Berakhir';
                } else {
                    $badge_color = 'bg-success';
                    $status_text = 'Aktif';
                }
            @endphp

            {{-- BUNGKUS KOLOM UTAMA --}}
            <div class="col-md-6 col-lg-4">
                
                {{-- KARTU TUGAS (Mulai) --}}
                <div class="card-pro bg-white p-4 shadow-sm h-100 position-relative border-top border-4 {{ str_replace('bg-', 'border-', explode(' ', $badge_color)[0]) }}">
                    
                    {{-- Badge Status di Pojok Kanan Atas --}}
                    <span class="position-absolute top-0 end-0 mt-3 me-3 badge {{ $badge_color }} rounded-pill px-3 py-2 shadow-sm">
                        {{ $status_text }}
                    </span>

                    <div class="d-flex align-items-center mb-3 mt-2">
                        <div class="task-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">{{ $tugas->mapel ?? 'Mata Pelajaran' }}</small>
                            <h5 class="fw-bold mb-0 text-dark">{{ $tugas->judul_tugas }}</h5>
                        </div>
                    </div>

                    <p class="text-muted small mb-4" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $tugas->deskripsi ?? 'Tidak ada deskripsi tambahan dari guru.' }}
                    </p>

                    <hr class="text-muted opacity-25">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-muted d-block">Batas Waktu:</small>
                            <span class="fw-bold {{ $sisa_hari < 0 ? 'text-danger' : 'text-dark' }}">
                                <i class="fas fa-clock me-1"></i> {{ date('d M Y - H:i', strtotime($tugas->deadline)) }}
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Aksi & Tampilan Nilai --}}
                    <div class="d-grid gap-2 mt-auto">
                        @if($tugas->file_tugas)
                            <a href="{{ asset('storage/uploads/tugas/'.$tugas->file_tugas) }}" target="_blank" class="btn btn-outline-primary rounded-pill fw-bold mb-2">
                                <i class="fas fa-download me-1"></i> Download Modul
                            </a>
                        @endif
                        
                        @php
                            // Cek apakah siswa ini sudah mengumpulkan tugas ini
                            $cek_kumpul = \App\Models\PengumpulanTugas::where('tugas_id', $tugas->id)
                                            ->where('nis', Auth::guard('siswa')->user()->nis)
                                            ->first();
                        @endphp

                        @if($cek_kumpul)
                            {{-- LOGIKA BARU: TAMPILKAN NILAI JIKA SUDAH DINILAI GURU --}}
                            @if($cek_kumpul->nilai !== null)
                                <div class="w-100 bg-success bg-opacity-10 border border-success border-opacity-50 rounded-4 px-4 py-3 text-center shadow-sm">
                                    <span class="text-success small fw-bold d-block mb-1"><i class="fas fa-star text-warning me-1"></i> NILAI TUGAS KAMU</span>
                                    <h2 class="fw-bold text-success mb-0" style="font-size: 2.5rem;">
                                        {{ $cek_kumpul->nilai }}<span class="fs-5 text-success opacity-75">/100</span>
                                    </h2>
                                </div>
                            @else
                                <button type="button" class="btn btn-secondary rounded-pill fw-bold" disabled style="background-color: #6c757d; border-color: #6c757d;">
                                    <i class="fas fa-hourglass-half me-1"></i> Menunggu Dinilai Guru
                                </button>
                            @endif
                        @else
                            {{-- Tombol yang ini yang tadi bikin error, sekarang sudah ada type="button" --}}
                            <button type="button" class="btn btn-primary rounded-pill fw-bold py-2" data-bs-toggle="modal" data-bs-target="#modalKumpul{{ $tugas->id }}">
                                <i class="fas fa-cloud-upload-alt me-1"></i> Kumpulkan Tugas
                            </button>
                        @endif
                    </div>
                </div> 
                {{-- KARTU TUGAS (Selesai) --}}

                {{-- Modal Upload Jawaban Premium (Ditaruh DI LUAR card-pro) --}}
                <div class="modal fade" id="modalKumpul{{ $tugas->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                            <div class="modal-header border-0 bg-light" style="border-radius: 20px 20px 0 0;">
                                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-upload text-primary me-2"></i>Upload Jawaban</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="small text-muted mb-4">Pastikan file jawaban kamu sudah benar sebelum di-upload. Format yang diterima: PDF, DOC, ZIP, JPG.</p>
                                
                                <form action="{{ route('siswa.tugas.kumpul', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <div class="border border-2 border-primary border-dashed rounded-3 p-4 text-center bg-primary bg-opacity-10" style="border-style: dashed;">
                                            <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                            <input type="file" name="file_jawaban" class="form-control bg-white" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm py-2">
                                        Kirim Jawaban Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 
            {{-- BUNGKUS KOLOM UTAMA (Selesai) --}}

        @empty
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/amber/surreal-hourglass.svg" width="250" class="mb-3 opacity-75">
                <h4 class="fw-bold text-dark">Hore! Tidak Ada Tugas</h4>
                <p class="text-muted">Kamu sudah menyelesaikan semua tugas. Waktunya bersantai atau pelajari materi baru.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection