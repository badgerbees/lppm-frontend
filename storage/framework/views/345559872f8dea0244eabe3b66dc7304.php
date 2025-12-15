

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="bi bi-house-door-fill"></i> Dashboard</h1>
        <p>Selamat datang kembali, Dr. Rini Handayani</p>
    </div>

    <!-- Summary Cards Row -->
    <div class="row mb-4">
        <!-- Total Hibah -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card summary-card primary">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-gift-fill"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Total Hibah</div>
                </div>
            </div>
        </div>

        <!-- Total Penelitian -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card summary-card success">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-flask-fill"></i>
                    </div>
                    <div class="stat-number">8</div>
                    <div class="stat-label">Penelitian Aktif</div>
                </div>
            </div>
        </div>

        <!-- Total Publikasi -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card summary-card warning">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div class="stat-number">15</div>
                    <div class="stat-label">Publikasi</div>
                </div>
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card summary-card danger">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-exclamation-circle-fill"></i>
                    </div>
                    <div class="stat-number">5</div>
                    <div class="stat-label">Tugas Pending</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons Row -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?php echo e(route('hibah.create')); ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-plus-circle"></i> Apply Hibah
                </a>
                <a href="<?php echo e(route('hibah.index')); ?>" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-list-check"></i> Lihat Daftar Hibah
                </a>
            </div>
        </div>
    </div>

    <!-- Main Features Row -->
    <div class="row mb-4">
        <div class="col-12 mb-3">
            <h5 class="text-dark fw-bold mb-4">Fitur Utama</h5>
        </div>

        <!-- Feature 1: Hibah Internal -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-gift-fill"></i>
                    </div>
                    <h5>Hibah Internal</h5>
                    <p>Kelola dan ajukan usulan hibah internal</p>
                    <a href="<?php echo e(route('hibah.index')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Feature 2: Penelitian & Pengabdian -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-flask-fill"></i>
                    </div>
                    <h5>Penelitian & Pengabdian</h5>
                    <p>Laporan penelitian dan pengabdian masyarakat</p>
                    <a href="<?php echo e(route('penelitian.index')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Feature 3: Publikasi -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <h5>Publikasi</h5>
                    <p>Artikel, buku, HKI, dan prototype</p>
                    <a href="<?php echo e(route('publikasi.artikel')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Feature 4: Surat Tugas -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <h5>Surat Tugas</h5>
                    <p>Kelola surat tugas dan aktivitas</p>
                    <a href="<?php echo e(route('surat-tugas.index')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Feature 5: Konferensi -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <h5>Konferensi</h5>
                    <p>Partisipasi dan laporan konferensi</p>
                    <a href="<?php echo e(route('konferensi.index')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Feature 5: Profil -->
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card feature-card h-100">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h5>Profil</h5>
                    <p>Kelola data profil dan informasi pribadi</p>
                    <a href="<?php echo e(route('profil.index')); ?>" class="btn btn-primary btn-sm mt-3">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Upcoming Deadlines Row -->
    <div class="row">
        <!-- Recent Activities -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i> Aktivitas Terbaru
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Aktivitas</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><small>08 Des 2024</small></td>
                                <td>Pengajuan Hibah Internal</td>
                                <td><span class="badge bg-info">Menunggu Verifikasi</span></td>
                            </tr>
                            <tr>
                                <td><small>07 Des 2024</small></td>
                                <td>Upload Laporan Penelitian</td>
                                <td><span class="badge bg-success">Diterima</span></td>
                            </tr>
                            <tr>
                                <td><small>05 Des 2024</small></td>
                                <td>Submission Artikel Jurnal</td>
                                <td><span class="badge bg-warning">Review</span></td>
                            </tr>
                            <tr>
                                <td><small>03 Des 2024</small></td>
                                <td>Registrasi Konferensi Internasional</td>
                                <td><span class="badge bg-success">Terdaftar</span></td>
                            </tr>
                            <tr>
                                <td><small>01 Des 2024</small></td>
                                <td>Pengajuan HKI</td>
                                <td><span class="badge bg-success">Diterima</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upcoming Deadlines -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-calendar-event"></i> Deadline Mendatang
                </div>
                <div class="card-body">
                    <!-- Deadline 1 -->
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">Hibah Internal 2024</h6>
                                <small class="text-muted">Pengajuan usulan</small>
                            </div>
                            <span class="badge bg-danger">2 hari</span>
                        </div>
                    </div>

                    <!-- Deadline 2 -->
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">Laporan Pengabdian</h6>
                                <small class="text-muted">Upload final report</small>
                            </div>
                            <span class="badge bg-warning">5 hari</span>
                        </div>
                    </div>

                    <!-- Deadline 3 -->
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">Surat Tugas Dosen</h6>
                                <small class="text-muted">Verifikasi dokumen</small>
                            </div>
                            <span class="badge bg-info">7 hari</span>
                        </div>
                    </div>

                    <!-- Deadline 4 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">Registrasi Konferensi</h6>
                                <small class="text-muted">Batas registrasi</small>
                            </div>
                            <span class="badge bg-success">10 hari</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/dashboard/index.blade.php ENDPATH**/ ?>