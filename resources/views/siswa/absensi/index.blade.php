@extends('layouts.master')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white p-4 text-center">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-camera me-2"></i> Absensi Selfie</h4>
                    <p class="mb-0 opacity-75 small">Wajib menggunakan seragam & wajah terlihat jelas</p>
                </div>

                <div class="card-body p-4">

                    {{-- === KONDISI 1: SUDAH ABSEN === --}}
                    @if($cek_absen)
                        <div class="text-center animate__animated animate__fadeIn">
                            <div class="mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Kamu Sudah Absen!</h3>
                            <p class="text-muted">Status: <span class="badge bg-success">{{ $cek_absen->status }}</span></p>
                            
                            {{-- Tampilkan Foto Bukti --}}
                            <div class="mt-3 p-2 border rounded bg-light">
                                <small class="text-muted d-block mb-2">Bukti Foto Kamu:</small>
                                <img src="{{ asset('storage/uploads/absensi/'.$cek_absen->foto_bukti) }}" class="img-fluid rounded shadow-sm" style="max-width: 100%; border-radius: 15px;">
                            </div>
                            
                            <div class="mt-4">
                                <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-primary rounded-pill px-4">Kembali ke Dashboard</a>
                            </div>
                        </div>

                    {{-- === KONDISI 2: BELUM ABSEN (FORM) === --}}
                    @else
                        <form action="{{ route('siswa.absensi.store') }}" method="POST" id="form-absen">
                            @csrf
                            
                            {{-- Input Tersembunyi buat nyimpen hasil foto --}}
                            <input type="hidden" name="foto_webcam" id="foto_webcam">

                            {{-- AREA KAMERA --}}
                            <div class="mb-3 text-center">
                                <div id="my_camera" class="d-block mx-auto rounded shadow-sm" style="width: 100%; max-width: 320px; height: 240px; background: #000;"></div>
                                
                                <div id="results" class="d-none mx-auto rounded shadow-sm" style="width: 100%; max-width: 320px;"></div>
                                
                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" onclick="take_snapshot()">
                                        <i class="fas fa-camera"></i> Ambil Foto
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3 d-none" id="btn-ulang" onclick="reset_camera()">
                                        <i class="fas fa-redo"></i> Foto Ulang
                                    </button>
                                </div>
                            </div>

                            <hr>

                            {{-- PILIHAN STATUS --}}
                            <div class="mb-4 text-center">
                                <label class="fw-bold mb-2 small text-muted">STATUS KEHADIRAN</label><br>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="status" id="hadir" value="Hadir" checked>
                                    <label class="btn btn-outline-success" for="hadir">Hadir</label>

                                    <input type="radio" class="btn-check" name="status" id="sakit" value="Sakit">
                                    <label class="btn btn-outline-info" for="sakit">Sakit</label>

                                    <input type="radio" class="btn-check" name="status" id="izin" value="Izin">
                                    <label class="btn btn-outline-warning" for="izin">Izin</label>
                                </div>
                            </div>

                            {{-- KETERANGAN (OPSIONAL) --}}
                            <div class="mb-4">
                                <textarea name="keterangan" class="form-control" rows="2" placeholder="Tulis keterangan jika Sakit/Izin..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm" onclick="return validasiFoto()">
                                KIRIM ABSENSI <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

{{-- SCRIPT KAMERA (Webcam.js) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>

<script language="JavaScript">
    // 1. Setting Kamera
    Webcam.set({
        width: 320,
        height: 240,
        image_format: 'jpeg',
        jpeg_quality: 90
    });
    
    // Pasang di div id="my_camera"
    Webcam.attach('#my_camera');

    // 2. Fungsi Ambil Foto
    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            // Masukkan data gambar ke input hidden
            document.getElementById('foto_webcam').value = data_uri;
            
            // Tampilkan preview gambar
            document.getElementById('results').innerHTML = '<img src="'+data_uri+'" class="img-fluid rounded"/>';
            
            // Tukar tampilan kamera vs gambar
            document.getElementById('my_camera').classList.add('d-none');
            document.getElementById('results').classList.remove('d-none');
            
            // Tampilkan tombol ulang
            document.getElementById('btn-ulang').classList.remove('d-none');
        });
    }

    // 3. Fungsi Foto Ulang
    function reset_camera() {
        document.getElementById('my_camera').classList.remove('d-none');
        document.getElementById('results').classList.add('d-none');
        document.getElementById('btn-ulang').classList.add('d-none');
        document.getElementById('foto_webcam').value = ''; // Kosongkan input
    }

    // 4. Validasi Biar Gak Bisa Kirim Kosong
    function validasiFoto() {
        var foto = document.getElementById('foto_webcam').value;
        if(foto == '') {
            alert('Waduh! Kamu belum ambil foto selfie. Klik tombol "Ambil Foto" dulu ya!');
            return false;
        }
        return true;
    }
</script>
@endsection