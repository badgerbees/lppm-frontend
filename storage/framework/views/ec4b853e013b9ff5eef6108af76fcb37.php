

<?php $__env->startSection('title', 'Surat Tugas'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-file-earmark-text"></i> Surat Tugas</h1>
            <p>Kelola surat tugas dan verifikasi dokumen</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Buat Surat Tugas
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari surat tugas..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Status</option>
                <option value="draft">Draft</option>
                <option value="pending">Menunggu Persetujuan</option>
                <option value="approved">Disetujui</option>
                <option value="completed">Selesai</option>
            </select>
        </div>
    </div>

    <!-- Surat Tugas Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="suratTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 20%;">Nomor Surat</th>
                        <th style="width: 20%;">Nama Penerima</th>
                        <th style="width: 20%;">Jenis Tugas</th>
                        <th style="width: 12%;">Tanggal</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 11%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>ST/LPPM/001/2024</td>
                        <td>Dr. Rini Handayani</td>
                        <td>Penelitian Internasional</td>
                        <td>15 Okt 2024</td>
                        <td><span class="badge bg-success">Disetujui</span></td>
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
                        <td>ST/LPPM/002/2024</td>
                        <td>Prof. Siti Nurhaliza</td>
                        <td>Konferensi Nasional</td>
                        <td>20 Okt 2024</td>
                        <td><span class="badge bg-info">Menunggu Persetujuan</span></td>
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
                        <td>ST/LPPM/003/2024</td>
                        <td>Dr. Ahmad Santoso</td>
                        <td>Pengabdian Masyarakat</td>
                        <td>25 Okt 2024</td>
                        <td><span class="badge bg-success">Disetujui</span></td>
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
                        <td>4</td>
                        <td>ST/LPPM/004/2024</td>
                        <td>Dr. Fatima Zahra</td>
                        <td>Kunjungan Industri</td>
                        <td>05 Nov 2024</td>
                        <td><span class="badge bg-secondary">Draft</span></td>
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

    <!-- Create Surat Tugas Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Buat Surat Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nomorSurat" class="form-label">Nomor Surat *</label>
                                <input type="text" class="form-control" id="nomorSurat" placeholder="ST/LPPM/XXX/2024" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggalSurat" class="form-label">Tanggal Surat *</label>
                                <input type="date" class="form-control" id="tanggalSurat" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="namaPenerima" class="form-label">Nama Penerima *</label>
                            <input type="text" class="form-control" id="namaPenerima" placeholder="Nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenisTugas" class="form-label">Jenis Tugas *</label>
                            <select class="form-select" id="jenisTugas" required>
                                <option value="">-- Pilih Jenis Tugas --</option>
                                <option value="penelitian">Penelitian Internasional</option>
                                <option value="konferensi">Konferensi</option>
                                <option value="pengabdian">Pengabdian Masyarakat</option>
                                <option value="kunjungan">Kunjungan Industri</option>
                                <option value="pelatihan">Pelatihan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggalMulai" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control" id="tanggalMulai" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggalAkhir" class="form-label">Tanggal Akhir *</label>
                                <input type="date" class="form-control" id="tanggalAkhir" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsiTugas" class="form-label">Deskripsi Tugas</label>
                            <textarea class="form-control" id="deskripsiTugas" rows="3" placeholder="Jelaskan detail tugas yang akan dilakukan"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="fileSurat" class="form-label">Upload File Surat</label>
                            <input type="file" class="form-control" id="fileSurat" accept=".pdf">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Buat Surat</button>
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
            const rows = document.getElementById('suratTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/surat-tugas/index.blade.php ENDPATH**/ ?>