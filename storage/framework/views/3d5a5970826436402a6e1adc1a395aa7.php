

<?php $__env->startSection('title', 'Laporan Penelitian'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <!-- MAIN CONTENT -->
        <div class="col-lg-8 order-lg-1">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <h1><i class="bi bi-flask-fill"></i> Laporan Penelitian</h1>
                <p>Kelola dan unggah laporan hasil penelitian Anda dengan mudah</p>
            </div>

            <!-- Upload Form Card -->
            <div class="card mb-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-cloud-upload"></i> Unggah Laporan Penelitian Baru</h6>
                </div>
                <div class="card-body">
                    <form class="needs-validation" novalidate>
                        <!-- SECTION 1: INFORMASI DASAR -->
                        <div class="mb-4">
                            <div class="alert alert-light border-start border-4 border-primary mb-3">
                                <h6 class="mb-0"><i class="bi bi-1-circle"></i> <strong>Informasi Penelitian</strong></h6>
                            </div>

                            <!-- Judul Penelitian -->
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Penelitian <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="judul" 
                                    placeholder="Contoh: Pengembangan Algoritma Machine Learning untuk Optimasi Produksi" 
                                    maxlength="150"
                                    required
                                >
                                <small class="text-muted">Maksimal 150 karakter</small>
                                <div class="invalid-feedback">
                                    Judul penelitian tidak boleh kosong.
                                </div>
                            </div>

                            <!-- Abstrak -->
                            <div class="mb-3">
                                <label for="abstrak" class="form-label">Abstrak <span class="text-danger">*</span></label>
                                <textarea 
                                    class="form-control" 
                                    id="abstrak" 
                                    rows="3" 
                                    placeholder="Ringkasan penelitian mencakup:&#10;• Latar belakang penelitian&#10;• Metode yang digunakan&#10;• Hasil utama&#10;• Kesimpulan dan rekomendasi" 
                                    required
                                ></textarea>
                                <small class="text-muted d-block mt-1">Jelaskan rangkuman singkat penelitian Anda</small>
                                <div class="invalid-feedback">
                                    Abstrak tidak boleh kosong.
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: DETAIL PENELITIAN -->
                        <div class="mb-4">
                            <div class="alert alert-light border-start border-4 border-success mb-3">
                                <h6 class="mb-0"><i class="bi bi-2-circle"></i> <strong>Detail Penelitian</strong></h6>
                            </div>

                            <!-- Ketua Peneliti -->
                            <div class="mb-3">
                                <label for="ketua" class="form-label">Ketua Peneliti <span class="text-danger">*</span></label>
                                <select class="form-select" id="ketua" required>
                                    <option value="">-- Pilih Ketua Peneliti --</option>
                                    <option value="dr-rini">Dr. Rini Handayani, M.Kom (NIDN: 0025079805)</option>
                                    <option value="prof-siti">Prof. Siti Nurhaliza, Ph.D (NIDN: 0012047509)</option>
                                    <option value="dr-ahmad">Dr. Ahmad Santoso (NIDN: 0018068901)</option>
                                    <option value="dr-fatima">Dr. Fatima Zahra, M.Si (NIDN: 0022055607)</option>
                                    <option value="dr-budi">Dr. Budi Hartono (NIDN: 0031088701)</option>
                                </select>
                                <small class="text-muted d-block mt-1">Pilih dosen yang bertanggung jawab atas penelitian ini</small>
                                <div class="invalid-feedback">
                                    Ketua peneliti harus dipilih.
                                </div>
                            </div>

                            <!-- Tahun Penelitian & Status -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tahun" class="form-label">Tahun Penelitian <span class="text-danger">*</span></label>
                                    <select class="form-select" id="tahun" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <option value="2024" selected>2024</option>
                                        <option value="2023">2023</option>
                                        <option value="2022">2022</option>
                                        <option value="2021">2021</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Tahun penelitian harus dipilih.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="status" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="berlangsung">Berlangsung</option>
                                        <option value="ditangguhkan">Ditangguhkan</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Status harus dipilih.
                                    </div>
                                </div>
                            </div>

                            <!-- Anggota Tim -->
                            <div class="mb-3">
                                <label for="anggota" class="form-label">Anggota Tim Peneliti (opsional)</label>
                                <textarea 
                                    class="form-control" 
                                    id="anggota" 
                                    rows="2"
                                    placeholder="Cantumkan nama, NIDN, dan universitas (satu baris per anggota)"
                                ></textarea>
                                <small class="text-muted d-block mt-1">Format: Nama, NIDN, Universitas</small>
                            </div>
                        </div>

                        <!-- SECTION 3: UPLOAD DOKUMEN -->
                        <div class="mb-4">
                            <div class="alert alert-light border-start border-4 border-warning mb-3">
                                <h6 class="mb-0"><i class="bi bi-3-circle"></i> <strong>Upload Dokumen Laporan</strong></h6>
                            </div>

                            <div class="card bg-light border-secondary">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="laporan" class="form-label">File Laporan Penelitian (PDF) <span class="text-danger">*</span></label>
                                        <input 
                                            type="file" 
                                            class="form-control" 
                                            id="laporan" 
                                            accept=".pdf"
                                            required
                                        >
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-info-circle"></i> Format: PDF | Max: 25MB
                                        </small>
                                        <div class="invalid-feedback">
                                            File laporan harus diunggah.
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="publikasi" class="form-label">Dokumentasi/Publikasi Hasil (opsional)</label>
                                        <input 
                                            type="file" 
                                            class="form-control" 
                                            id="publikasi" 
                                            accept=".pdf,.doc,.docx"
                                        >
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-info-circle"></i> Jurnal, artikel, atau publikasi lainnya
                                        </small>
                                    </div>

                                    <div class="mb-0">
                                        <label for="dokumen" class="form-label">Dokumen Tambahan (opsional)</label>
                                        <input 
                                            type="file" 
                                            class="form-control" 
                                            id="dokumen" 
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png"
                                            multiple
                                        >
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-info-circle"></i> Foto, data, atau dokumen pendukung lainnya
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-upload"></i> Unggah Laporan
                            </button>
                            <button type="reset" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar Laporan -->
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h6 class="mb-3">Daftar Laporan Penelitian Saya</h6>
                    <input 
                        type="text" 
                        class="form-control" 
                        placeholder="Cari laporan penelitian..." 
                        id="searchInput"
                    >
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="penelitianTable">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No.</th>
                                <th style="width: 35%;">Judul Penelitian</th>
                                <th style="width: 12%;">Tahun</th>
                                <th style="width: 15%;">Status</th>
                                <th style="width: 33%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>
                                    <strong>Pengembangan Algoritma Machine Learning untuk Optimasi Produksi</strong>
                                    <br>
                                    <small class="text-muted">Ketua: Dr. Rini Handayani</small>
                                </td>
                                <td>2024</td>
                                <td><span class="badge bg-success">Selesai</span></td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" title="Download">
                                        <i class="bi bi-download"></i> Download
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>
                                    <strong>Analisis Keamanan Cyber pada Sistem Perbankan Digital</strong>
                                    <br>
                                    <small class="text-muted">Ketua: Prof. Siti Nurhaliza</small>
                                </td>
                                <td>2024</td>
                                <td><span class="badge bg-info">Berlangsung</span></td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" title="Download">
                                        <i class="bi bi-download"></i> Download
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>
                                    <strong>Inovasi Teknologi IoT untuk Smart Campus</strong>
                                    <br>
                                    <small class="text-muted">Ketua: Dr. Ahmad Santoso</small>
                                </td>
                                <td>2023</td>
                                <td><span class="badge bg-success">Selesai</span></td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" title="Download">
                                        <i class="bi bi-download"></i> Download
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>
                                    <strong>Strategi Pemasaran Digital untuk UMKM</strong>
                                    <br>
                                    <small class="text-muted">Ketua: Dr. Fatima Zahra</small>
                                </td>
                                <td>2023</td>
                                <td><span class="badge bg-success">Selesai</span></td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" title="Download">
                                        <i class="bi bi-download"></i> Download
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
        </div>

        <!-- SIDEBAR: INSTRUCTIONS & TIPS -->
        <div class="col-lg-4 mb-4 order-lg-2">
            <div class="card bg-light border-primary mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-list-check"></i> Panduan Unggah Laporan</h6>
                </div>
                <div class="card-body">
                    <!-- Numbered Steps -->
                    <div class="mb-4">
                        <h6 class="mb-2"><i class="bi bi-1-circle-fill text-primary"></i> Isi Informasi</h6>
                        <p class="small text-muted mb-0">Lengkapi data penelitian termasuk judul, abstrak, ketua peneliti, dan status.</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="mb-2"><i class="bi bi-2-circle-fill text-success"></i> Upload Dokumen</h6>
                        <p class="small text-muted mb-0">Unggah file laporan penelitian dalam format PDF beserta dokumen pendukung.</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="mb-2"><i class="bi bi-3-circle-fill text-warning"></i> Verifikasi</h6>
                        <p class="small text-muted mb-0">Sistem akan memverifikasi dokumen Anda dalam 3-5 hari kerja.</p>
                    </div>

                    <!-- Tips Card -->
                    <div class="alert alert-info mb-3">
                        <h6 class="alert-heading mb-2"><i class="bi bi-lightbulb"></i> Tips & Panduan</h6>
                        <ul class="small mb-0" style="padding-left: 1.2rem;">
                            <li>Gunakan judul yang jelas dan deskriptif</li>
                            <li>Abstrak minimal 100 kata</li>
                            <li>File PDF tidak boleh ada proteksi</li>
                            <li>Dokumen harus lengkap sesuai panduan</li>
                        </ul>
                    </div>

                    <!-- Requirements Card -->
                    <div class="alert alert-warning mb-0">
                        <h6 class="alert-heading mb-2"><i class="bi bi-exclamation-triangle"></i> Persyaratan Dokumen</h6>
                        <ul class="small mb-0" style="padding-left: 1.2rem;">
                            <li><strong>Laporan:</strong> PDF, max 25MB</li>
                            <li><strong>Publikasi:</strong> PDF/DOC, max 5MB</li>
                            <li><strong>Dokumen Lain:</strong> Multiple files ok</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card bg-light">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Tambahan</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-3">
                            <strong>Waktu Verifikasi:</strong><br>
                            <span class="text-muted">3-5 hari kerja</span>
                        </li>
                        <li class="mb-3">
                            <strong>Maksimal File:</strong><br>
                            <span class="text-muted">25MB per laporan</span>
                        </li>
                        <li>
                            <strong>Hubungi Admin:</strong><br>
                            <small class="text-muted">
                                Email: penelitian@lppm.ac.id<br>
                                Phone: (021) 123-4567
                            </small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Form validation
            const form = document.querySelector('.needs-validation');
            if (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            }

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function () {
                    const filter = this.value.toLowerCase();
                    const rows = document.getElementById('penelitianTable').querySelectorAll('tbody tr');
                    rows.forEach(row => {
                        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
                    });
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/penelitian/index.blade.php ENDPATH**/ ?>