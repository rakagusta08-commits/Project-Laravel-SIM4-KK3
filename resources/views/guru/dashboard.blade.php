@extends('layouts.master')

@section('title', 'Ultimate Dashboard - SIM SEKOLAH')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary-grad: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --dark-grad: linear-gradient(135deg, #232526 0%, #414345 100%);
        --glass: rgba(255, 255, 255, 0.9);
    }

    body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; color: #333; }
    
    .fade-in { animation: fadeIn 0.8s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* CARD STYLING */
    .card-pro { 
        border: none; 
        border-radius: 24px; 
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        overflow: hidden;
    }
    .card-pro:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }

    /* DASHBOARD TOP HEADER */
    .header-box {
        background: var(--primary-grad);
        color: white;
        border-radius: 30px;
        padding: 40px;
        position: relative;
    }
    .clock-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 20px;
    }

    /* WARNING BOX STYLE */
    .warning-box {
        background: white;
        border-radius: 30px;
        padding: 60px 40px;
        text-align: center;
        border: 2px dashed #667eea;
    }

    /* TABLE STYLING */
    .table-custom thead { background: #f8f9fa; color: #6c757d; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
    .table-custom td { vertical-align: middle; font-size: 0.9rem; padding: 15px; border-top: 1px solid #f0f0f0; }
    .status-badge { padding: 6px 12px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; }

    /* QUICK BUTTONS */
    .btn-quick {
        border-radius: 18px;
        padding: 15px;
        text-align: left;
        font-weight: 600;
        transition: 0.3s;
        border: 1px solid #eee;
        background: white;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }
    .btn-quick:hover { background: #f8f9fa; border-color: #667eea; color: #667eea; transform: scale(1.02); }

    /* 🚀 STYLE KALENDER MINI */
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
        text-align: center;
    }
    .calendar-day-header {
        font-size: 0.75rem;
        font-weight: 700;
        color: #6c757d;
        padding-bottom: 10px;
    }
    .calendar-date {
        padding: 8px 0;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }
    .calendar-date:hover:not(.muted) {
        background: #f1f5f9;
        color: #2563eb;
    }
    .calendar-date.active {
        background: #2563eb;
        color: white;
        box-shadow: 0 4px 10px rgba(37,99,235,0.3);
    }
    .calendar-date.muted {
        color: #cbd5e1;
        cursor: default;
    }
</style>

<div class="container-fluid py-4 fade-in">
    
    {{-- 1. HEADER & DIGITAL CLOCK --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="header-box shadow-lg d-flex align-items-center">
                <div class="me-4 d-none d-md-block">
                    <div class="bg-white rounded-circle p-3" style="width: 100px; height: 100px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/3429/3429433.png" class="img-fluid" alt="Admin">
                    </div>
                </div>
                <div>
                    <h1 class="fw-bold mb-2">Pusat Kendali {{ session('nama_kelas_aktif') ?? 'Sistem' }} 🚀</h1>
                    <p class="fs-5 opacity-75 mb-0">Selamat bekerja, <b>{{ Auth::guard('guru')->user()->nama_guru }}</b>. 
                        @if(session('nama_kelas_aktif'))
                            Anda sedang mengelola kelas <b>{{ session('nama_kelas_aktif') }}</b>.
                        @else
                            Silakan pilih kelas untuk memfilter data.
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-center">
            <div class="card-pro h-100 shadow-lg bg-dark text-white p-4" style="background: var(--dark-grad);">
                <div class="clock-box h-100 d-flex flex-column justify-content-center">
                    <h1 id="clock" class="fw-bold display-4 mb-0" style="letter-spacing: 2px;">00:00:00</h1>
                    <p id="date" class="text-uppercase small fw-bold opacity-50 mt-2 mb-0"></p>
                </div>
            </div>
        </div>
    </div>

    {{-- CEK APAKAH GURU SUDAH PILIH KELAS? --}}
    @if(session('id_kelas_aktif') || Auth::guard('guru')->user()->role == 'admin')

        {{-- 2. STATS COUNTER --}}
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card-pro bg-white p-4 shadow-sm text-center border-bottom border-4 border-primary">
                    <div class="text-primary mb-2"><i class="fas fa-user-graduate fa-2x"></i></div>
                    <h6 class="text-muted fw-bold small">SISWA @if(session('nama_kelas_aktif')) KELAS @else TOTAL @endif</h6>
                    <h2 class="fw-bold">{{ $jumlah_siswa }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-pro bg-white p-4 shadow-sm text-center border-bottom border-4 border-success">
                    <div class="text-success mb-2"><i class="fas fa-chalkboard-teacher fa-2x"></i></div>
                    <h6 class="text-muted fw-bold small">TOTAL GURU</h6>
                    <h2 class="fw-bold">{{ $jumlah_guru }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-pro bg-white p-4 shadow-sm text-center border-bottom border-4 border-warning">
                    <div class="text-warning mb-2"><i class="fas fa-school fa-2x"></i></div>
                    <h6 class="text-muted fw-bold small">TOTAL KELAS</h6>
                    <h2 class="fw-bold">{{ $jumlah_kelas }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-pro bg-white p-4 shadow-sm text-center border-bottom border-4 border-danger">
                    <div class="text-danger mb-2"><i class="fas fa-tasks fa-2x"></i></div>
                    <h6 class="text-muted fw-bold small">TUGAS @if(session('nama_kelas_aktif')) KELAS @else AKTIF @endif</h6>
                    <h2 class="fw-bold">{{ $jumlah_tugas }}</h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- 3. KIRI: GRAFIK & JADWAL --}}
            <div class="col-lg-8">
                <div class="card-pro bg-white p-4 shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-pie me-2 text-primary"></i>Statistik Absensi {{ session('nama_kelas_aktif') ?? 'Siswa' }} Hari Ini</h5>
                        <span class="badge bg-light text-dark rounded-pill p-2 px-3 border">{{ date('d M Y') }}</span>
                    </div>
                    <canvas id="absensiChart" style="max-height: 280px;"></canvas>
                </div>

                <div class="card-pro bg-white shadow-sm">
                    <div class="p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-calendar-check me-2 text-success"></i>Jadwal Mengajar {{ session('nama_kelas_aktif') }}</h5>
                        <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-light rounded-pill px-3 border">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr><th>Jam</th><th>Mata Pelajaran</th><th>Kelas</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @forelse($jadwal_hari_ini ?? [] as $j)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $j->jam }}</td>
                                    <td class="fw-bold">{{ $j->mapel }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $j->kelas }}</span></td>
                                    <td><span class="status-badge bg-success bg-opacity-10 text-success text-center border border-success border-opacity-25">AKTIF</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada jadwal hari ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 4. KANAN: AKSI CEPAT, KALENDER & DEADLINE --}}
            <div class="col-lg-4">
                
                {{-- Aksi Cepat --}}
                <div class="card-pro bg-white p-4 shadow-sm mb-4 border-top border-4 border-warning">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat</h5>
                    </div>
                    
                    <a href="{{ route('absensi.index') }}" class="btn-quick text-decoration-none text-dark shadow-xs">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 40px;"><i class="fas fa-calendar-check text-primary"></i></div>
                        Kelola Absensi
                    </a>
                    <a href="{{ route('tugas.create') }}" class="btn-quick text-decoration-none text-dark shadow-xs">
                        <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 40px;"><i class="fas fa-upload text-success"></i></div>
                        Input Tugas Baru
                    </a>
                    
                    @if(Auth::guard('guru')->user()->role == 'admin')
                    <a href="{{ route('siswa.create') }}" class="btn-quick text-decoration-none text-dark shadow-xs">
                        <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 40px;"><i class="fas fa-user-plus text-info"></i></div>
                        Tambah Siswa
                    </a>
                    @endif

                    {{-- Tombol Keluar Kelas --}}
                    @if(session('id_kelas_aktif'))
                    <div class="mt-4">
                        <a href="{{ route('guru.keluar-kelas') }}" class="btn btn-danger w-100 rounded-pill py-3 fw-bold shadow-lg animate__animated animate__pulse animate__infinite" style="transition: 0.3s; font-size: 1rem; border: none;">
                            <i class="fas fa-door-open me-2 fa-lg"></i> KELUAR / GANTI KELAS
                        </a>
                        <small class="text-muted d-block text-center mt-2" style="font-size: 0.75rem;">Klik untuk pindah ke ruangan kelas lain.</small>
                    </div>
                    @endif
                </div>

                {{-- 🚀 WIDGET KALENDER MINI --}}
                <div class="card-pro bg-white p-4 shadow-sm mb-4 border-top border-4 border-info">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-calendar-alt me-2 text-info"></i>Kalender</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-light border rounded-circle shadow-sm" id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                            <button class="btn btn-sm btn-light border rounded-circle shadow-sm" id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                    
                    <div class="text-center fw-bold text-primary mb-3 fs-5" id="monthYear"></div>
                    
                    {{-- Nama Hari --}}
                    <div class="calendar-grid">
                        <div class="calendar-day-header text-danger">Min</div>
                        <div class="calendar-day-header">Sen</div>
                        <div class="calendar-day-header">Sel</div>
                        <div class="calendar-day-header">Rab</div>
                        <div class="calendar-day-header">Kam</div>
                        <div class="calendar-day-header">Jum</div>
                        <div class="calendar-day-header text-primary">Sab</div>
                    </div>
                    {{-- Tanggal --}}
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>

                {{-- Deadline Tugas --}}
                <div class="card-pro bg-white p-4 shadow-sm border-top border-4 border-danger">
                    <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-tasks me-2 text-danger"></i>Deadline Tugas {{ session('nama_kelas_aktif') }}</h5>
                    @forelse($tugas_terbaru ?? [] as $t)
                    <div class="d-flex align-items-center mb-3 p-3 rounded-4 border" style="background: #fafafa;">
                        <div class="me-3 text-danger"><i class="fas fa-file-pdf fa-2x"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 small text-uppercase">{{ $t->judul_tugas }}</h6>
                            <small class="text-muted">Sampai: <b class="text-danger">{{ $t->deadline }}</b></small>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted py-3 small">Belum ada tugas di kelas ini.</p>
                    @endforelse
                </div>

            </div>
        </div>

    @else
        {{-- 🛑 TAMPILAN JIKA BELUM PILIH KELAS --}}
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="warning-box shadow-lg fade-in">
                    <div class="mb-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" style="width: 150px;" alt="Pilih Kelas">
                    </div>
                    <h2 class="fw-bold text-dark mb-3">Akses Data Terkunci!</h2>
                    <p class="text-muted fs-5 mb-4">Maaf Gus, kamu belum memilih kelas yang ingin dikelola.<br>Silakan pilih kelas terlebih dahulu untuk melihat statistik, jadwal, dan tugas.</p>
                    <a href="{{ route('guru.pilih-kelas') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm">
                        <i class="fas fa-chalkboard me-2"></i> Pilih Kelas Sekarang
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // 1. JAM DIGITAL
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('date').innerText = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }
    setInterval(updateClock, 1000); updateClock();

    @if(session('id_kelas_aktif') || Auth::guard('guru')->user()->role == 'admin')
    // 2. GRAFIK ABSENSI
    const ctx = document.getElementById('absensiChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
            datasets: [{
                label: 'Jumlah Siswa',
                data: [{{ $hadir ?? 0 }}, {{ $sakit ?? 0 }}, {{ $izin ?? 0 }}, {{ $alpa ?? 0 }}],
                backgroundColor: [
                    'rgba(25, 135, 84, 0.8)', 
                    'rgba(13, 202, 240, 0.8)', 
                    'rgba(255, 193, 7, 0.8)',  
                    'rgba(220, 53, 69, 0.8)'   
                ],
                borderColor: ['#198754', '#0dcaf0', '#ffc107', '#dc3545'],
                borderWidth: 2,
                borderRadius: 12,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: '#f0f0f0' }, beginAtZero: true },
                x: { grid: { display: false } }
            }
        }
    });

    // 🚀 3. WIDGET KALENDER LOGIC
    const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    const grid = document.getElementById("calendarGrid");
    const monthYear = document.getElementById("monthYear");
    
    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    const realDate = new Date(); // Menyimpan tanggal asli hari ini

    function renderCalendar(month, year) {
        grid.innerHTML = "";
        monthYear.innerText = `${monthNames[month]} ${year}`;

        let firstDay = new Date(year, month, 1).getDay(); // Hari pertama bulan ini
        let daysInMonth = new Date(year, month + 1, 0).getDate(); // Jumlah hari bulan ini
        let daysInPrevMonth = new Date(year, month, 0).getDate(); // Jumlah hari bulan sebelumnya

        // Tanggal dari bulan sebelumnya (Muted)
        for (let i = firstDay; i > 0; i--) {
            grid.innerHTML += `<div class="calendar-date muted">${daysInPrevMonth - i + 1}</div>`;
        }

        // Tanggal bulan ini
        for (let i = 1; i <= daysInMonth; i++) {
            let isToday = (i === realDate.getDate() && month === realDate.getMonth() && year === realDate.getFullYear()) ? "active" : "";
            grid.innerHTML += `<div class="calendar-date ${isToday}">${i}</div>`;
        }

        // Sisa tanggal untuk bulan depannya agar grid penuh (Muted)
        let totalCells = firstDay + daysInMonth;
        let remainingCells = (Math.ceil(totalCells / 7) * 7) - totalCells;
        for (let i = 1; i <= remainingCells; i++) {
            grid.innerHTML += `<div class="calendar-date muted">${i}</div>`;
        }
    }

    // Tombol Next/Prev Bulan
    document.getElementById("prevMonth").addEventListener("click", () => {
        currentMonth--;
        if (currentMonth < 0) { currentMonth = 11; currentYear--; }
        renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("nextMonth").addEventListener("click", () => {
        currentMonth++;
        if (currentMonth > 11) { currentMonth = 0; currentYear++; }
        renderCalendar(currentMonth, currentYear);
    });

    // Jalankan kalender saat pertama kali buka
    renderCalendar(currentMonth, currentYear);
    @endif
</script>
@endsection