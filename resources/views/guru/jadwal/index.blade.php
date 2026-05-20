@extends('layouts.master')

@section('title', 'Data Jadwal Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold text-primary">Daftar Jadwal Pelajaran</h5>
                    
                    {{-- 🔒 GEMBOK 1: Tombol Tambah cuma buat Admin --}}
                    @if(Auth::guard('guru')->user()->role == 'admin')
                        <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Jadwal
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    
                                    {{-- 🔒 GEMBOK 2: Header Kolom Aksi cuma buat Admin --}}
                                    @if(Auth::guard('guru')->user()->role == 'admin')
                                        <th width="200">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwals as $j)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $j->hari }}</span></td>
                                    <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                    <td>{{ $j->mata_pelajaran }}</td>
                                    <td>{{ $j->kelas }}</td>
                                    
                                    {{-- 🔒 GEMBOK 3: Tombol Edit & Hapus cuma buat Admin --}}
                                    @if(Auth::guard('guru')->user()->role == 'admin')
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('jadwal.edit', $j->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    {{-- Kolom otomatis menyesuaikan: 6 kalau Admin, 5 kalau Guru biasa --}}
                                    <td colspan="{{ Auth::guard('guru')->user()->role == 'admin' ? '6' : '5' }}" class="text-center text-muted py-4">Data jadwal belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection