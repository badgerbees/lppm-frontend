

<?php $__env->startSection('title', 'Publikasi Artikel'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-file-text"></i> Publikasi Artikel</h1>
            <p>Kelola artikel dan jurnal yang telah dipublikasikan</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Artikel
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari artikel..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Status</option>
                <option value="draft">Draft</option>
                <option value="submitted">Submitted</option>
                <option value="published">Published</option>
            </select>
        </div>
    </div>

    <!-- Articles Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="artikelTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 25%;">Judul Artikel</th>
                        <th style="width: 18%;">Jurnal/Media</th>
                        <th style="width: 15%;">Penulis</th>
                        <th style="width: 12%;">Tahun</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 13%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Deep Learning Applications in Medical Image Analysis</strong>
                            <br>
                            <small class="text-muted">DOI: 10.1234/example.2024</small>
                        </td>
                        <td>IEEE Transactions</td>
                        <td>Dr. Rini Handayani</td>
                        <td>2024</td>
                        <td><span class="badge bg-success">Published</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <strong>Cybersecurity Framework for Digital Financial Services</strong>
                            <br>
                            <small class="text-muted">DOI: 10.5678/example.2024</small>
                        </td>
                        <td>Journal of Cybersecurity</td>
                        <td>Prof. Siti Nurhaliza</td>
                        <td>2024</td>
                        <td><span class="badge bg-info">Published</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <strong>IoT Implementation for Smart Campus Monitoring</strong>
                            <br>
                            <small class="text-muted">Under Review</small>
                        </td>
                        <td>Sensors Journal</td>
                        <td>Dr. Ahmad Santoso</td>
                        <td>2024</td>
                        <td><span class="badge bg-warning text-dark">Review</span></td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" title="Download">
                                <i class="bi bi-download"></i>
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

    <!-- Add Article Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Artikel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judulArtikel" class="form-label">Judul Artikel *</label>
                            <input type="text" class="form-control" id="judulArtikel" placeholder="Masukkan judul artikel" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="namaJurnal" class="form-label">Nama Jurnal/Media *</label>
                                <input type="text" class="form-control" id="namaJurnal" placeholder="Nama jurnal/media publikasi" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahunArtikel" class="form-label">Tahun *</label>
                                <input type="number" class="form-control" id="tahunArtikel" placeholder="2024" min="2000" max="2100" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="penulis" class="form-label">Penulis *</label>
                            <input type="text" class="form-control" id="penulis" placeholder="Nama penulis" required>
                        </div>
                        <div class="mb-3">
                            <label for="doiArtikel" class="form-label">DOI (opsional)</label>
                            <input type="text" class="form-control" id="doiArtikel" placeholder="10.xxxx/xxxxx">
                        </div>
                        <div class="mb-3">
                            <label for="fileArtikel" class="form-label">Upload File PDF/Link</label>
                            <input type="file" class="form-control" id="fileArtikel" accept=".pdf">
                            <small class="text-muted">atau masukkan link eksternal</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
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
            const rows = document.getElementById('artikelTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/publikasi/artikel.blade.php ENDPATH**/ ?>