<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM4') | Sistem Informasi Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --primary-light: #eff6ff;
            --sidebar-w:     240px;
            --header-h:      60px;
            --sidebar-bg:    #1e293b;
            --sidebar-text:  #94a3b8;
            --sidebar-hover: rgba(255,255,255,.07);
            --sidebar-active:#2563eb;
            --bg:            #f1f5f9;
            --card-bg:       #ffffff;
            --border:        #e2e8f0;
            --text:          #1e293b;
            --muted:         #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ══════════════════════════════
           SIDEBAR
        ══════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 1000;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        /* Logo */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px;
            height: var(--header-h);
            border-bottom: 1px solid rgba(255,255,255,.07);
            text-decoration: none;
            flex-shrink: 0;
        }
        .brand-icon {
            width: 34px; height: 34px;
            background: var(--primary);
            border-radius: 8px;
            display: grid; place-items: center;
            font-size: 16px; color: #fff;
            flex-shrink: 0;
        }
        .brand-name  { font-size: 15px; font-weight: 800; color: #fff; letter-spacing: -.3px; }
        .brand-sub   { font-size: 10px; color: var(--sidebar-text); }

        /* Nav section */
        .nav-section { padding: 20px 12px 4px; }
        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: all .2s;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .nav-item i { width: 18px; text-align: center; font-size: 14px; }
        .nav-item:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .nav-item.active {
            background: rgba(37,99,235,.3);
            color: #fff;
            border-left: 3px solid var(--primary);
        }
        .nav-badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 99px;
        }

        /* Sidebar Footer / User */
        .sidebar-footer {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.07);
            flex-shrink: 0;
        }
        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255,255,255,.06);
        }
        .user-avatar img { width: 34px; height: 34px; border-radius: 50%; }
        .user-name { font-size: 13px; font-weight: 600; color: #fff; line-height: 1.2; }
        .user-role { font-size: 11px; color: var(--sidebar-text); }
        .btn-logout-side {
            margin-left: auto;
            background: none;
            border: none;
            color: #64748b;
            font-size: 15px;
            cursor: pointer;
            padding: 4px;
            border-radius: 6px;
            transition: all .2s;
        }
        .btn-logout-side:hover { color: #ef4444; background: rgba(239,68,68,.1); }

        /* ══════════════════════════════
           MAIN AREA
        ══════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Header */
        .topbar {
            height: var(--header-h);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 500;
        }
        
        /* ✅ FIX 2: Tombol Garis Tiga (Hamburger) disembunyikan di Laptop */
        .sidebar-toggle {
            display: none; 
            background: transparent;
            border: none;
            font-size: 20px;
            color: var(--muted);
            cursor: pointer;
            padding: 0;
            margin-right: 15px;
        }
        
        .topbar-title { font-size: 16px; font-weight: 700; }
        .topbar-breadcrumb { font-size: 12px; color: var(--muted); }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }

        .notif-btn {
            width: 36px; height: 36px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: grid; place-items: center;
            font-size: 15px;
            color: var(--muted);
            text-decoration: none;
            position: relative;
            transition: all .2s;
        }
        .notif-btn:hover { border-color: var(--primary); color: var(--primary); }
        .notif-dot {
            position: absolute; top: -3px; right: -3px;
            width: 12px; height: 12px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid var(--card-bg);
        }

        /* Page Content */
        .page-content {
            padding: 24px;
            flex: 1;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 20px;
        }
        .page-header h4 { font-size: 20px; font-weight: 800; }
        .page-header p  { font-size: 13px; color: var(--muted); margin-top: 2px; }

        /* Alert override */
        .alert {
            border-radius: 10px !important;
            border: none !important;
            font-size: 13.5px;
            font-weight: 500;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #22c55e !important;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444 !important;
        }

        /* Card override */
        .card {
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 4px rgba(0,0,0,.04) !important;
        }
        .card-header {
            background: var(--card-bg) !important;
            border-bottom: 1px solid var(--border) !important;
            font-weight: 700;
            font-size: 14px;
            border-radius: 12px 12px 0 0 !important;
            padding: 14px 18px !important;
        }

        /* Table override */
        .table { font-size: 13.5px; }
        .table thead th {
            background: #f8fafc;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
        }
        .table td {
            padding: 11px 14px;
            vertical-align: middle;
            border-color: var(--border);
        }
        .table tbody tr:hover { background: #f8fafc; }

        /* Buttons override */
        .btn {
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 8px 16px !important;
            transition: all .2s !important;
        }
        .btn-primary { background: var(--primary) !important; border-color: var(--primary) !important; }

        /* Form controls */
        .form-control, .form-select {
            border-radius: 8px !important;
            border-color: var(--border) !important;
            font-size: 13.5px !important;
            padding: 9px 14px !important;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: block; } /* Tombol Garis Tiga Aktif di HP */
            .sidebar-overlay {
                display: none;
                position: fixed; inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }
            .sidebar-overlay.open { display: block; }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .page-content { animation: fadeUp .35s ease; }
    </style>

    @stack('styles')
</head>
<body>

{{-- Mobile overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">

    <a href="#" class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
        <div>
            <div class="brand-name">SIM<span style="color:#60a5fa">4</span></div>
            <div class="brand-sub">Sistem Informasi Sekolah</div>
        </div>
    </a>

    @php
        $isGuru  = Auth::guard('guru')->check();
        $isSiswa = Auth::guard('siswa')->check();
        
        // Ambil data user aktif
        $userActive = $isGuru ? Auth::guard('guru')->user() : ($isSiswa ? Auth::guard('siswa')->user() : null);
        
        $name    = $userActive ? ($isGuru ? $userActive->nama_guru : $userActive->nama_siswa) : 'Guest';
        $roleLabel = $isGuru ? ucfirst($userActive->role) : ($isSiswa ? 'Siswa' : '');

        // 🚀 LOGIKA NOTIFIKASI PINTAR (MENGECEK TUGAS YANG BELUM DINILAI)
        // ✅ FIX 3: Tambahan class_exists agar web tidak meledak jika tabel belum dibuat
        $notifCount = 0;
        $notifs = [];
        if($isGuru) {
            if(class_exists('\App\Models\PengumpulanTugas')) {
                // Ambil 5 tugas terakhir yang sudah dikumpul siswa TAPI nilainya masih kosong (null)
                $notifs = \App\Models\PengumpulanTugas::whereNull('nilai')->orderBy('created_at', 'desc')->take(5)->get();
                $notifCount = \App\Models\PengumpulanTugas::whereNull('nilai')->count();
            }
        }
    @endphp

    {{-- MENU GURU --}}
    @if($isGuru)
        <div class="nav-section">
            <div class="nav-section-label">Menu Utama</div>
            <a href="{{ route('guru.dashboard') }}"
               class="nav-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>

            @if($userActive->role == 'admin')
                <a href="{{ route('siswa.index') }}"
                class="nav-item {{ request()->routeIs('siswa.index') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i> Data Siswa
                </a>
                <a href="{{ route('guru.index') }}"
                class="nav-item {{ request()->routeIs('guru.index') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Data Guru
                </a>
                <a href="{{ route('kelas.index') }}"
                class="nav-item {{ request()->routeIs('kelas.index') ? 'active' : '' }}">
                    <i class="fas fa-school"></i> Data Kelas
                </a>
            @endif
        </div>

        <div class="nav-section">
            <div class="nav-section-label">Akademik</div>
            @if(session('id_kelas_aktif') || $userActive->role == 'admin')
                <a href="{{ route('absensi.index') }}" class="nav-item {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i> Absensi
                </a>
                <a href="{{ route('jadwal.index') }}" class="nav-item {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i> Jadwal
                </a>
                <a href="{{ route('tugas.index') }}" class="nav-item {{ request()->routeIs('tugas.*') ? 'active' : '' }}">
                    <i class="fas fa-tasks"></i> Tugas
                </a>
            @else
                <a href="#" class="nav-item text-muted" onclick="alert('Akses Terkunci! Silakan pilih kelas di Dashboard terlebih dahulu.'); return false;" style="opacity: 0.6; cursor: not-allowed;">
                    <i class="fas fa-clipboard-check"></i> Absensi <i class="fas fa-lock ms-auto text-warning"></i>
                </a>
                <a href="#" class="nav-item text-muted" onclick="alert('Akses Terkunci! Silakan pilih kelas di Dashboard terlebih dahulu.'); return false;" style="opacity: 0.6; cursor: not-allowed;">
                    <i class="fas fa-calendar-alt"></i> Jadwal <i class="fas fa-lock ms-auto text-warning"></i>
                </a>
                <a href="#" class="nav-item text-muted" onclick="alert('Akses Terkunci! Silakan pilih kelas di Dashboard terlebih dahulu.'); return false;" style="opacity: 0.6; cursor: not-allowed;">
                    <i class="fas fa-tasks"></i> Tugas <i class="fas fa-lock ms-auto text-warning"></i>
                </a>
            @endif
        </div>

    {{-- MENU SISWA --}}
    @elseif($isSiswa)
        <div class="nav-section">
            <div class="nav-section-label">Menu Utama</div>
            <a href="{{ route('siswa.dashboard') }}"
               class="nav-item {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="{{ route('siswa.absensi.index') }}"
               class="nav-item {{ request()->routeIs('siswa.absensi.*') ? 'active' : '' }}">
                <i class="fas fa-camera"></i> Absensi
            </a>
            <a href="{{ route('siswa.tugas') }}"
               class="nav-item {{ request()->routeIs('siswa.tugas') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> Tugas
            </a>
            <a href="{{ route('siswa.jadwal') }}"
               class="nav-item {{ request()->routeIs('siswa.jadwal') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal
            </a>
            <a href="{{ route('siswa.profil') }}"
               class="nav-item {{ request()->routeIs('siswa.profil') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Profil Saya
            </a>
        </div>
    @endif

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=2563eb&color=fff&bold=true"
                     alt="{{ $name }}">
            </div>
            <div>
                <div class="user-name">{{ $name }}</div>
                <div class="user-role">{{ $roleLabel }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout-side" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>

</aside>

<div class="main-wrapper">

    <header class="topbar">
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('page-subtitle', 'Selamat datang kembali')</div>
        </div>
        <div class="topbar-right d-flex align-items-center">
            
            <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill border border-primary border-opacity-25 d-none d-md-block">
                <i class="fas fa-user-tag me-1"></i> {{ $roleLabel }}
            </div>

            @if(session('nama_kelas_aktif'))
                <div class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill border border-success border-opacity-25 ms-2 d-none d-md-block">
                    <i class="fas fa-door-open me-1"></i> {{ session('nama_kelas_aktif') }}
                </div>
            @endif

            {{-- 🚀 TOMBOL LONCENG NOTIFIKASI YANG SUDAH AKTIF --}}
            <div class="dropdown ms-3">
                <a href="#" class="notif-btn" data-bs-toggle="dropdown" aria-expanded="false" style="position: relative;">
                    <i class="fas fa-bell"></i>
                    {{-- Titik merah cuma muncul kalau ada tugas yang belum dinilai --}}
                    @if($notifCount > 0)
                        <div class="notif-dot animate__animated animate__flash animate__infinite"></div>
                    @endif
                </a>
                
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-0" style="width: 320px; border-radius: 12px; z-index: 1050; overflow: hidden;">
                    <li class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                        <span class="fw-bold text-dark" style="font-size: 14px;">Notifikasi Tugas</span>
                        @if($notifCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $notifCount }} Baru</span>
                        @endif
                    </li>
                    <li>
                        <div style="max-height: 300px; overflow-y: auto;">
                            @if($isGuru && $notifCount > 0)
                                @foreach($notifs as $n)
                                    <a class="dropdown-item py-3 border-bottom text-wrap" href="{{ route('tugas.index') }}">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; flex-shrink: 0;">
                                                <i class="fas fa-file-upload"></i>
                                            </div>
                                            <div style="line-height: 1.3;">
                                                <span class="d-block text-dark fw-bold" style="font-size: 13px;">Tugas Baru Terkumpul!</span>
                                                <span class="d-block text-muted mt-1" style="font-size: 12px;">Siswa dengan NIS <b>{{ $n->nis }}</b> baru saja mengirimkan jawaban.</span>
                                                <small class="text-primary mt-2 d-block fw-bold" style="font-size: 10px;"><i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @elseif($isGuru && $notifCount == 0)
                                <div class="p-5 text-center text-muted">
                                    <i class="fas fa-check-circle text-success fa-3x mb-3 opacity-50"></i>
                                    <span class="d-block fw-bold text-dark" style="font-size: 14px;">Semua Beres!</span>
                                    <span class="d-block mt-1" style="font-size: 12px;">Tidak ada tugas baru yang perlu dinilai.</span>
                                </div>
                            @else
                                <div class="p-4 text-center text-muted" style="font-size: 13px;">Belum ada notifikasi baru untukmu.</div>
                            @endif
                        </div>
                    </li>
                </ul>
            </div>

            <img src="https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=2563eb&color=fff&bold=true"
                 width="38" height="38" class="rounded-circle ms-3 shadow-sm" style="cursor:pointer;">
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center py-4" style="font-size:12px; color: #94a3b8; border-top: 1px solid var(--border); background: var(--card-bg);">
        &copy; {{ date('Y') }} SIM4 — Sistem Informasi Manajemen Sekolah. Crafted by <b>Gustavo</b>.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }
</script>
</body>
</html>