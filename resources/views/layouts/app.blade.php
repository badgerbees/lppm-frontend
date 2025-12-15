<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LPPM Dashboard') - LPPM System</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- ===== SIDEBAR ===== -->
        <nav class="sidebar">
            <!-- Sidebar Brand -->
            <div class="sidebar-brand">
                <h5><i class="bi bi-mortarboard-fill"></i> LPPM</h5>
                <p>Lembaga Penelitian & Pengabdian Masyarakat</p>
            </div>

            <!-- Sidebar Navigation -->
            <ul class="nav flex-column">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Hibah -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gift-fill"></i>
                        <span>Hibah</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('hibah.index') }}">
                                <i class="bi bi-list-ul"></i> Daftar Hibah
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('hibah.create') }}">
                                <i class="bi bi-plus-circle"></i> Ajukan Hibah
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Penelitian & Pengabdian -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-flask-fill"></i>
                        <span>Penelitian</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('penelitian.index') }}">
                                <i class="bi bi-flask-fill"></i> Laporan Penelitian
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('pengabdian.index') }}">
                                <i class="bi bi-people-fill"></i> Pengabdian Masyarakat
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Publikasi -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-book-fill"></i>
                        <span>Publikasi</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('publikasi.artikel') }}">
                                <i class="bi bi-file-text"></i> Artikel
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('publikasi.buku') }}">
                                <i class="bi bi-book"></i> Buku
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('publikasi.hki') }}">
                                <i class="bi bi-shield-check"></i> HKI
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('publikasi.prototype') }}">
                                <i class="bi bi-gear-fill"></i> Prototype
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Surat Tugas -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('surat-tugas.index') }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Surat Tugas</span>
                    </a>
                </li>

                <!-- Konferensi -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('konferensi.index') }}">
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Konferensi</span>
                    </a>
                </li>

                <!-- Profil -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profil.index') }}">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
            </ul>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer mt-5 pt-3 border-top">
                <a href="#" class="nav-link text-center text-small">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </div>
        </nav>

        <!-- ===== MAIN CONTENT ===== -->
        <div class="main-content w-100">
            <!-- Top Bar -->
            <div class="topbar">
                <button class="toggle-sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="navbar-brand">@yield('title', 'LPPM Dashboard')</h6>
                <div class="topbar-right">
                    <!-- Notification -->
                    <div class="notification-badge">
                        <button class="btn btn-link position-relative text-dark" data-bs-toggle="dropdown">
                            <i class="bi bi-bell-fill" style="font-size: 1.3rem;"></i>
                            <span class="badge-counter">3</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><small>Hibah baru tersedia</small></a></li>
                            <li><a class="dropdown-item" href="#"><small>Deadline penelitian besok</small></a></li>
                            <li><a class="dropdown-item" href="#"><small>Laporan pengabdian ditolak</small></a></li>
                        </ul>
                    </div>

                    <!-- User Profile -->
                    <div class="user-profile">
                        <button class="btn btn-link text-dark dropdown-toggle" data-bs-toggle="dropdown">
                            <div class="user-avatar">DR</div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profil.index') }}">Profil Saya</a></li>
                            <li><a class="dropdown-item" href="#">Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="text-center py-3 text-muted border-top mt-5">
                <p class="mb-0">&copy; 2024 LPPM System. All rights reserved.</p>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/custom.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
