@extends('layouts.app')

@section('title', 'Publikasi Prototype')

@section('content')
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-gear-fill"></i> Publikasi Prototype</h1>
            <p>Kelola prototype dan produk yang telah dikembangkan</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Prototype
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari prototype..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Status</option>
                <option value="concept">Konsep</option>
                <option value="development">Sedang Dikembangkan</option>
                <option value="ready">Siap Gunakan</option>
                <option value="production">Produksi</option>
            </select>
        </div>
    </div>

    <!-- Prototype Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="prototypeTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 25%;">Nama Prototype</th>
                        <th style="width: 20%;">Kategori</th>
                        <th style="width: 15%;">Pengembang</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 12%;">Tahun</th>
                        <th style="width: 11%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Smart Parking Management System</strong>
                            <br>
                            <small class="text-muted">Sistem manajemen parkir cerdas berbasis IoT</small>
                        </td>
                        <td>IoT & Smart City</td>
                        <td>Dr. Rini Handayani</td>
                        <td><span class="badge bg-success">Siap Gunakan</span></td>
                        <td>2024</td>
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
                            <strong>Mobile Payment Security Platform</strong>
                            <br>
                            <small class="text-muted">Platform keamanan pembayaran mobile</small>
                        </td>
                        <td>Fintech & Security</td>
                        <td>Prof. Siti Nurhaliza</td>
                        <td><span class="badge bg-warning text-dark">Sedang Dikembangkan</span></td>
                        <td>2024</td>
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
                            <strong>Environmental Quality Monitoring Tool</strong>
                            <br>
                            <small class="text-muted">Tool monitoring kualitas lingkungan real-time</small>
                        </td>
                        <td>Environmental Tech</td>
                        <td>Dr. Ahmad Santoso</td>
                        <td><span class="badge bg-info">Konsep</span></td>
                        <td>2024</td>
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
                            <strong>Medical Diagnostic Assistant AI</strong>
                            <br>
                            <small class="text-muted">Asisten diagnostik medis berbasis AI</small>
                        </td>
                        <td>Healthcare AI</td>
                        <td>Dr. Fatima Zahra</td>
                        <td><span class="badge bg-success">Siap Gunakan</span></td>
                        <td>2023</td>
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

    <!-- Add Prototype Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Prototype</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="namaPrototype" class="form-label">Nama Prototype *</label>
                            <input type="text" class="form-control" id="namaPrototype" placeholder="Masukkan nama prototype" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsiPrototype" class="form-label">Deskripsi *</label>
                            <textarea class="form-control" id="deskripsiPrototype" rows="3" placeholder="Jelaskan prototype dan fitur-fiturnya" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategoriPrototype" class="form-label">Kategori *</label>
                                <select class="form-select" id="kategoriPrototype" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="iot">IoT & Smart City</option>
                                    <option value="fintech">Fintech & Security</option>
                                    <option value="healthcare">Healthcare AI</option>
                                    <option value="education">Education Tech</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pengembangPrototype" class="form-label">Pengembang *</label>
                                <input type="text" class="form-control" id="pengembangPrototype" placeholder="Nama pengembang" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="statusPrototype" class="form-label">Status *</label>
                                <select class="form-select" id="statusPrototype" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="concept">Konsep</option>
                                    <option value="development">Sedang Dikembangkan</option>
                                    <option value="ready">Siap Gunakan</option>
                                    <option value="production">Produksi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahunPrototype" class="form-label">Tahun *</label>
                                <input type="number" class="form-control" id="tahunPrototype" placeholder="2024" min="2000" max="2100" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="filePrototype" class="form-label">Upload File/Dokumentasi</label>
                            <input type="file" class="form-control" id="filePrototype">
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
            const rows = document.getElementById('prototypeTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
@endpush
