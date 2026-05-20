@extends('layouts.master')

@section('content')
<div class="container py-4 animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">📋 Manajemen Absensi</h2>
            <p class="text-muted">Pilih kelas untuk mengabsen atau melihat rekap harian.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="fas fa-calendar-day me-1"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 animate__animated animate__backInDown" style="border-radius: 15px;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @foreach($data_kelas as $kelas)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 animate__animated animate__zoomIn" style="border-radius: 25px; transition: 0.4s; overflow: hidden;">
                {{-- Bagian Atas Card --}}
                <div class="card-body p-4 text-center">
                    <div class="icon-box mb-3 mx-auto shadow-sm" style="width: 70px; height: 70px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(168, 85, 247, 0.1)); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                    
                    <h4 class="fw-bold mb-1 text-dark">{{ $kelas->nama_kelas }}</h4>
                    <p class="text-muted small mb-4">
                        <i class="fas fa-door-open me-1"></i> Ruang: {{ $kelas->ruangan ?? '-' }}
                    </p>
                    
                    <div class="d-grid gap-2">
                        {{-- Tombol Utama: Input Absen --}}
                        <a href="{{ route('absensi.input', $kelas->id) }}" class="btn btn-primary rounded-pill fw-bold py-2 shadow-sm">
                            Mulai Absensi <i class="fas fa-edit ms-2"></i>
                        </a>
                        
                        {{-- Tombol Sekunder: Rekap --}}
                        <a href="{{ route('absensi.rekap', $kelas->id) }}" class="btn btn-outline-secondary btn-sm rounded-pill py-2">
                            <i class="fas fa-history me-1"></i> Lihat Rekap Hari Ini
                        </a>
                    </div>
                </div>

                {{-- Footer Card (Opsional: Info Tambahan) --}}
                <div class="card-footer bg-light border-0 py-3 text-center">
                    <small class="text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase;">
                        SMKN 4 BANDUNG
                    </small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    /* Efek Hover Card biar makin premium */
    .card:hover { 
        transform: translateY(-12px); 
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.1) !important; 
        border: 1px solid rgba(99, 102, 241, 0.2) !important;
    }
    
    .icon-box {
        transition: 0.3s;
    }
    
    .card:hover .icon-box {
        transform: rotate(-10deg) scale(1.1);
        background: linear-gradient(135deg, var(--accent), #a855f7) !important;
    }

    .card:hover .icon-box i {
        color: white !important;
    }
</style>
@endsection