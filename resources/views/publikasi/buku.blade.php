@extends('layouts.app')

@section('title', 'Publikasi Buku')

@section('content')
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-book"></i> Publikasi Buku</h1>
            <p>Kelola buku dan monograf yang telah dipublikasikan</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Cari buku..." id="searchInput">
        </div>
        <div class="col-md-6">
            <select class="form-select">
                <option value="">Filter Jenis</option>
                <option value="buku">Buku</option>
                <option value="monograf">Monograf</option>
                <option value="chapter">Book Chapter</option>
            </select>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="bukuTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 25%;">Judul Buku</th>
                        <th style="width: 18%;">Penerbit</th>
                        <th style="width: 15%;">Pengarang</th>
                        <th style="width: 12%;">Tahun</th>
                        <th style="width: 12%;">Jenis</th>
                        <th style="width: 13%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Artificial Intelligence for Modern Business Solutions</strong>
                            <br>
                            <small class="text-muted">ISBN: 978-1234567890</small>
                        </td>
                        <td>Academic Press</td>
                        <td>Dr. Rini Handayani</td>
                        <td>2024</td>
                        <td><span class="badge bg-info">Buku</span></td>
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
                            <strong>Digital Transformation in Financial Services</strong>
                            <br>
                            <small class="text-muted">ISBN: 978-0987654321</small>
                        </td>
                        <td>Routledge</td>
                        <td>Prof. Siti Nurhaliza</td>
                        <td>2023</td>
                        <td><span class="badge bg-success">Buku</span></td>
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
                            <strong>Smart Campus Implementation: Case Studies from Indonesian Universities</strong>
                            <br>
                            <small class="text-muted">ISBN: 978-5555666666</small>
                        </td>
                        <td>Penerbit Lokal</td>
                        <td>Dr. Ahmad Santoso</td>
                        <td>2024</td>
                        <td><span class="badge bg-warning text-dark">Monograf</span></td>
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

    <!-- Add Book Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judulBuku" class="form-label">Judul Buku *</label>
                            <input type="text" class="form-control" id="judulBuku" placeholder="Masukkan judul buku" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="penerbit" class="form-label">Penerbit *</label>
                                <input type="text" class="form-control" id="penerbit" placeholder="Nama penerbit" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahunBuku" class="form-label">Tahun *</label>
                                <input type="number" class="form-control" id="tahunBuku" placeholder="2024" min="2000" max="2100" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pengarang" class="form-label">Pengarang *</label>
                                <input type="text" class="form-control" id="pengarang" placeholder="Nama pengarang" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jenisBuku" class="form-label">Jenis *</label>
                                <select class="form-select" id="jenisBuku" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="buku">Buku</option>
                                    <option value="monograf">Monograf</option>
                                    <option value="chapter">Book Chapter</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="isbnBuku" class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbnBuku" placeholder="978-0000000000">
                        </div>
                        <div class="mb-3">
                            <label for="fileBuku" class="form-label">Upload File</label>
                            <input type="file" class="form-control" id="fileBuku" accept=".pdf">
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
            const rows = document.getElementById('bukuTable').querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
    </script>
@endpush
