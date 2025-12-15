

<?php $__env->startSection('title', 'Konferensi'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-megaphone-fill"></i> Konferensi & Seminar</h1>
            <p>Kelola partisipasi konferensi dan seminar</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Konferensi
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari konferensi..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Jenis</option>
                <option value="nasional">Nasional</option>
                <option value="internasional">Internasional</option>
                <option value="lokal">Lokal</option>
            </select>
        </div>
    </div>

    <!-- Konferensi Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="konferensiTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 25%;">Nama Konferensi</th>
                        <th style="width: 15%;">Lokasi</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 15%;">Peserta</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 13%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>International Conference on Artificial Intelligence 2024</strong>
                            <br>
                            <small class="text-muted">Presenter: Dr. Rini Handayani</small>
                        </td>
                        <td>Singapore</td>
                        <td>12-15 Dec 2024</td>
                        <td>1 Orang</td>
                        <td><span class="badge bg-success">Terdaftar</span></td>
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
                            <strong>Seminar Nasional Cybersecurity 2024</strong>
                            <br>
                            <small class="text-muted">Peserta: Prof. Siti Nurhaliza, 2 orang lagi</small>
                        </td>
                        <td>Jakarta</td>
                        <td>20-21 Nov 2024</td>
                        <td>3 Orang</td>
                        <td><span class="badge bg-success">Terdaftar</span></td>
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
                            <strong>Workshop IoT untuk Smart Cities</strong>
                            <br>
                            <small class="text-muted">Presenter: Dr. Ahmad Santoso</small>
                        </td>
                        <td>Bandung</td>
                        <td>10-11 Jan 2025</td>
                        <td>2 Orang</td>
                        <td><span class="badge bg-info">Pendaftaran Dibuka</span></td>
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
                        <td>
                            <strong>International Symposium on Healthcare Innovation</strong>
                            <br>
                            <small class="text-muted">Presenter: Dr. Fatima Zahra</small>
                        </td>
                        <td>Bangkok</td>
                        <td>15-18 Feb 2025</td>
                        <td>1 Orang</td>
                        <td><span class="badge bg-warning text-dark">Menunggu Konfirmasi</span></td>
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

    <!-- Add Konferensi Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Konferensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="namaKonferensi" class="form-label">Nama Konferensi *</label>
                            <input type="text" class="form-control" id="namaKonferensi" placeholder="Nama konferensi/seminar" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenisKonferensi" class="form-label">Jenis Konferensi *</label>
                            <select class="form-select" id="jenisKonferensi" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="nasional">Nasional</option>
                                <option value="internasional">Internasional</option>
                                <option value="lokal">Lokal</option>
                                <option value="workshop">Workshop</option>
                                <option value="seminar">Seminar</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lokasiKonferensi" class="form-label">Lokasi *</label>
                                <input type="text" class="form-control" id="lokasiKonferensi" placeholder="Kota/Negara" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="negaraKonferensi" class="form-label">Negara *</label>
                                <input type="text" class="form-control" id="negaraKonferensi" placeholder="Negara penyelenggara" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggalMulaik" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control" id="tanggalMulaik" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tanggalAkhirk" class="form-label">Tanggal Akhir *</label>
                                <input type="date" class="form-control" id="tanggalAkhirk" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jumlahPeserta" class="form-label">Jumlah Peserta *</label>
                            <input type="number" class="form-control" id="jumlahPeserta" placeholder="Jumlah peserta" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="statusKehadiran" class="form-label">Status Kehadiran *</label>
                            <select class="form-select" id="statusKehadiran" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="presenter">Presenter</option>
                                <option value="peserta">Peserta</option>
                                <option value="organizing">Panitia</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fileSertifikat" class="form-label">Upload Sertifikat/Bukti</label>
                            <input type="file" class="form-control" id="fileSertifikat" accept=".pdf">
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
            const rows = document.getElementById('konferensiTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/konferensi/index.blade.php ENDPATH**/ ?>