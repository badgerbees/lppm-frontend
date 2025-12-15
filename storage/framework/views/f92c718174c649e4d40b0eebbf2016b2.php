

<?php $__env->startSection('title', 'Pengabdian Masyarakat'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-people-fill"></i> Pengabdian Masyarakat</h1>
            <p>Kelola laporan pengabdian masyarakat Anda</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-upload"></i> Upload Laporan
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input 
                type="text" 
                class="form-control" 
                placeholder="Cari kegiatan pengabdian..." 
                id="searchInput"
            >
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Status</option>
                <option value="draft">Draft</option>
                <option value="submitted">Sudah Submitted</option>
                <option value="approved">Disetujui</option>
            </select>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="pengabdianTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 30%;">Judul Kegiatan</th>
                        <th style="width: 20%;">Lokasi</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 30%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Pelatihan Teknologi Informasi untuk UMKM</strong>
                            <br>
                            <small class="text-muted">Ketua: Dr. Rini Handayani</small>
                        </td>
                        <td>Jakarta Timur</td>
                        <td><span class="badge bg-success">Selesai</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <strong>Program Pemberdayaan Komunitas Digital</strong>
                            <br>
                            <small class="text-muted">Ketua: Prof. Siti Nurhaliza</small>
                        </td>
                        <td>Bogor</td>
                        <td><span class="badge bg-info">Berlangsung</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <strong>Workshop Sustainability untuk Industri Manufaktur</strong>
                            <br>
                            <small class="text-muted">Ketua: Dr. Ahmad Santoso</small>
                        </td>
                        <td>Bekasi</td>
                        <td><span class="badge bg-success">Selesai</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>
                            <strong>Program Literasi Kesehatan di Daerah Tertinggal</strong>
                            <br>
                            <small class="text-muted">Ketua: Dr. Fatima Zahra</small>
                        </td>
                        <td>Cianjur</td>
                        <td><span class="badge bg-secondary">Draft</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-upload"></i> Upload Laporan Pengabdian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judulKegiatan" class="form-label">Judul Kegiatan *</label>
                            <input type="text" class="form-control" id="judulKegiatan" placeholder="Masukkan judul kegiatan" required>
                        </div>
                        <div class="mb-3">
                            <label for="lokasiKegiatan" class="form-label">Lokasi *</label>
                            <input type="text" class="form-control" id="lokasiKegiatan" placeholder="Masukkan lokasi kegiatan" required>
                        </div>
                        <div class="mb-3">
                            <label for="filePengabdian" class="form-label">File PDF *</label>
                            <input type="file" class="form-control" id="filePengabdian" accept=".pdf" required>
                            <small class="text-muted">Maksimal 15 MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = document.getElementById('pengabdianTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/pengabdian/index.blade.php ENDPATH**/ ?>