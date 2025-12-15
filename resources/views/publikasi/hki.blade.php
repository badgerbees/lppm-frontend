@extends('layouts.app')

@section('title', 'HKI')

@section('content')
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-shield-check"></i> Hak Kekayaan Intelektual (HKI)</h1>
            <p>Kelola hak paten, copyright, dan merek dagang</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah HKI
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari HKI..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Jenis</option>
                <option value="paten">Paten</option>
                <option value="copyright">Copyright</option>
                <option value="merek">Merek Dagang</option>
                <option value="desain">Desain Industri</option>
            </select>
        </div>
    </div>

    <!-- HKI Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="hkiTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 25%;">Judul/Nama HKI</th>
                        <th style="width: 20%;">Jenis HKI</th>
                        <th style="width: 15%;">Pencipta/Penemu</th>
                        <th style="width: 15%;">Nomor HKI</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 12%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Smart Energy Management System</strong>
                            <br>
                            <small class="text-muted">Sistem manajemen energi cerdas</small>
                        </td>
                        <td><span class="badge bg-info">Paten</span></td>
                        <td>Dr. Rini Handayani</td>
                        <td>IDP-2024-001234</td>
                        <td><span class="badge bg-success">Granted</span></td>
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
                            <strong>AI-based Fraud Detection Framework</strong>
                            <br>
                            <small class="text-muted">Framework deteksi fraud berbasis AI</small>
                        </td>
                        <td><span class="badge bg-success">Copyright</span></td>
                        <td>Prof. Siti Nurhaliza</td>
                        <td>Copyright-2024-005678</td>
                        <td><span class="badge bg-success">Registered</span></td>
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
                            <strong>IoT Smart Campus Platform</strong>
                            <br>
                            <small class="text-muted">Platform kampus pintar IoT</small>
                        </td>
                        <td><span class="badge bg-warning text-dark">Merek</span></td>
                        <td>Dr. Ahmad Santoso</td>
                        <td>Merek-2024-009876</td>
                        <td><span class="badge bg-info">Pending</span></td>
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
                            <strong>Medical Image Analysis Tool</strong>
                            <br>
                            <small class="text-muted">Tool analisis citra medis</small>
                        </td>
                        <td><span class="badge bg-secondary">Desain Industri</span></td>
                        <td>Dr. Fatima Zahra</td>
                        <td>Desain-2024-003344</td>
                        <td><span class="badge bg-success">Registered</span></td>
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

    <!-- Add HKI Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah HKI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judulHKI" class="form-label">Judul/Nama HKI *</label>
                            <input type="text" class="form-control" id="judulHKI" placeholder="Masukkan nama HKI" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenisHKI" class="form-label">Jenis HKI *</label>
                                <select class="form-select" id="jenisHKI" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="paten">Paten</option>
                                    <option value="copyright">Copyright</option>
                                    <option value="merek">Merek Dagang</option>
                                    <option value="desain">Desain Industri</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="penolakHKI" class="form-label">Pencipta/Penemu *</label>
                                <input type="text" class="form-control" id="penolakHKI" placeholder="Nama pencipta" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsiHKI" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsiHKI" rows="3" placeholder="Deskripsi HKI"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nomorHKI" class="form-label">Nomor HKI</label>
                                <input type="text" class="form-control" id="nomorHKI" placeholder="Nomor pendaftaran/paten">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahunHKI" class="form-label">Tahun Permohonan *</label>
                                <input type="number" class="form-control" id="tahunHKI" placeholder="2024" min="2000" max="2100" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="fileHKI" class="form-label">Upload Dokumen</label>
                            <input type="file" class="form-control" id="fileHKI" accept=".pdf">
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
@endsection

@push('scripts')
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = document.getElementById('hkiTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
@endpush
