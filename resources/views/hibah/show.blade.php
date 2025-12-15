@extends('layouts.app')

@section('title', 'Hibah Pradita Detail')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="bi bi-gift-fill"></i> Hibah Pradita Detail</h1>
        <p>Pengembangan Sistem AI untuk Otomasi Kampus</p>
    </div>

    <!-- Requirements Alert Card -->
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <h6 class="alert-heading mb-2"><strong>Anggota dosen minimum 2</strong></h6>
        <ul class="mb-2">
            <li>Harus melibatkan minimum 3 orang Mahasiswa</li>
            <li>Luaran belum ditambahkan</li>
            <li>Integrasi Matakuliah belum ditambahkan</li>
            <li>RAB Belum ada</li>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <!-- Tab Navigation -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <ul class="nav nav-tabs nav-fill mb-0" role="tablist" style="gap: 0;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active text-white" id="genap-tab" data-bs-toggle="tab" data-bs-target="#genap" type="button" role="tab" aria-controls="genap" aria-selected="true">
                        Genap 2026-2027
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab" aria-controls="profil" aria-selected="false">
                        Profil Ketua
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="informasi-tab" data-bs-toggle="tab" data-bs-target="#informasi" type="button" role="tab" aria-controls="informasi" aria-selected="false">
                        Informasi Ajuan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="anggota-tab" data-bs-toggle="tab" data-bs-target="#anggota" type="button" role="tab" aria-controls="anggota" aria-selected="false">
                        Anggota Dosen
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="mahasiswa-tab" data-bs-toggle="tab" data-bs-target="#mahasiswa" type="button" role="tab" aria-controls="mahasiswa" aria-selected="false">
                        Mahasiswa
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="monodosen-tab" data-bs-toggle="tab" data-bs-target="#monodosen" type="button" role="tab" aria-controls="monodosen" aria-selected="false">
                        Monodosen
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="luaran-tab" data-bs-toggle="tab" data-bs-target="#luaran" type="button" role="tab" aria-controls="luaran" aria-selected="false">
                        Luaran
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="integrasi-tab" data-bs-toggle="tab" data-bs-target="#integrasi" type="button" role="tab" aria-controls="integrasi" aria-selected="false">
                        Integrasi
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="rab-tab" data-bs-toggle="tab" data-bs-target="#rab" type="button" role="tab" aria-controls="rab" aria-selected="false">
                        RAB
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="mitra-tab" data-bs-toggle="tab" data-bs-target="#mitra" type="button" role="tab" aria-controls="mitra" aria-selected="false">
                        Mitra
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary" type="button" role="tab" aria-controls="summary" aria-selected="false">
                        Summary
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-white" id="histories-tab" data-bs-toggle="tab" data-bs-target="#histories" type="button" role="tab" aria-controls="histories" aria-selected="false">
                        Histories
                    </button>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Genap 2026-2027 Tab -->
            <div class="tab-pane fade show active" id="genap" role="tabpanel" aria-labelledby="genap-tab">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-info-circle"></i> <strong>Status & Persyaratan Hibah</strong></h6>
                    
                    <!-- Requirements Checklist -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-check-circle text-success me-2" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <strong>Anggota Dosen minimum 2</strong>
                                            <small class="text-muted d-block">Diperlukan setidaknya 2 dosen</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-x-circle text-danger me-2" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <strong>Harus melibatkan minimum 3 orang Mahasiswa</strong>
                                            <small class="text-muted d-block">Diperlukan minimal 3 mahasiswa</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-x-circle text-danger me-2" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <strong>Luaran belum ditambahkan</strong>
                                            <small class="text-muted d-block">Tambahkan luaran penelitian</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="list-group">
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-x-circle text-danger me-2" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <strong>Integrasi Matakuliah belum ditambahkan</strong>
                                            <small class="text-muted d-block">Tambahkan integrasi matakuliah</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-x-circle text-danger me-2" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <strong>RAB Belum ada</strong>
                                            <small class="text-muted d-block">Upload dokumen RAB (Rencana Anggaran Biaya)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6><strong>Ringkasan Status</strong></h6>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100">
                                <span class="text-white fw-bold">40%</span>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block">3 dari 6 persyaratan terpenuhi</small>
                    </div>
                </div>
            </div>

            <!-- Profil Ketua Tab -->
            <div class="tab-pane fade" id="profil" role="tabpanel" aria-labelledby="profil-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Profil Ketua Peneliti</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama:</strong> Dr. Rini Handayani, M.Kom</p>
                            <p><strong>NIDN:</strong> 0025079805</p>
                            <p><strong>Jabatan:</strong> Dosen Tetap</p>
                            <p><strong>Email:</strong> rini.handayani@university.ac.id</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Telp:</strong> 081234567890</p>
                            <p><strong>Bidang Keahlian:</strong> Artificial Intelligence</p>
                            <p><strong>Institusi:</strong> LPPM Pradita University</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Ajuan Tab -->
            <div class="tab-pane fade" id="informasi" role="tabpanel" aria-labelledby="informasi-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Informasi Pengajuan Hibah</strong></h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Judul:</strong> Pengembangan Sistem AI untuk Otomasi Kampus</p>
                            <p><strong>Jenis Hibah:</strong> Penelitian Internal</p>
                            <p><strong>Periode:</strong> 2026-2027 (Genap)</p>
                            <p><strong>Tanggal Pengajuan:</strong> 16 September 2025</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> <span class="badge bg-success">Disetujui</span></p>
                            <p><strong>Dana Disetujui:</strong> Rp 250.000.000</p>
                            <p><strong>Target Luaran:</strong> 2 Publikasi + 1 Hak Cipta</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Anggota Dosen Tab -->
            <div class="tab-pane fade" id="anggota" role="tabpanel" aria-labelledby="anggota-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Anggota Dosen</strong></h6>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Dosen</th>
                                <th>NIDN</th>
                                <th>Peranan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Dr. Rini Handayani, M.Kom</td>
                                <td>0025079805</td>
                                <td>Ketua</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Prof. Siti Nurhaliza, Ph.D</td>
                                <td>0012047509</td>
                                <td>Anggota</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Anggota Dosen
                    </button>
                </div>
            </div>

            <!-- Mahasiswa Tab -->
            <div class="tab-pane fade" id="mahasiswa" role="tabpanel" aria-labelledby="mahasiswa-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Mahasiswa Terlibat</strong></h6>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Diperlukan minimum 3 mahasiswa</strong> untuk memenuhi persyaratan hibah
                    </div>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Mahasiswa</th>
                                <th>NIM</th>
                                <th>Program Studi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada mahasiswa yang ditambahkan</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
                    </button>
                </div>
            </div>

            <!-- Monodosen Tab -->
            <div class="tab-pane fade" id="monodosen" role="tabpanel" aria-labelledby="monodosen-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Monodosen</strong></h6>
                    <p class="text-muted">Belum ada data monodosen</p>
                </div>
            </div>

            <!-- Luaran Tab -->
            <div class="tab-pane fade" id="luaran" role="tabpanel" aria-labelledby="luaran-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Luaran Penelitian</strong></h6>
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i> <strong>Luaran belum ditambahkan</strong> - Tambahkan luaran penelitian untuk melengkapi persyaratan
                    </div>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Jenis Luaran</th>
                                <th>Deskripsi</th>
                                <th>Target</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada luaran yang ditambahkan</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Luaran
                    </button>
                </div>
            </div>

            <!-- Integrasi Matakuliah Tab -->
            <div class="tab-pane fade" id="integrasi" role="tabpanel" aria-labelledby="integrasi-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Integrasi Matakuliah</strong></h6>
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i> <strong>Integrasi Matakuliah belum ditambahkan</strong>
                    </div>
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Matakuliah</th>
                                <th>SKS</th>
                                <th>Dosen Pengampu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada matakuliah yang diintegrasikan</td>
                            </tr>
                        </tbody>
                    </table>
                    <button class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Integrasi
                    </button>
                </div>
            </div>

            <!-- RAB Tab -->
            <div class="tab-pane fade" id="rab" role="tabpanel" aria-labelledby="rab-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Rencana Anggaran Biaya (RAB)</strong></h6>
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i> <strong>RAB Belum ada</strong> - Upload dokumen RAB untuk melengkapi persyaratan
                    </div>
                    <div class="card border-light">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-3 text-muted">Belum ada file RAB yang diupload</p>
                            <button class="btn btn-primary">
                                <i class="bi bi-cloud-upload"></i> Upload RAB
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mitra Tab -->
            <div class="tab-pane fade" id="mitra" role="tabpanel" aria-labelledby="mitra-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Mitra Terlibat</strong></h6>
                    <p class="text-muted">Belum ada mitra yang ditambahkan</p>
                </div>
            </div>

            <!-- Summary Tab -->
            <div class="tab-pane fade" id="summary" role="tabpanel" aria-labelledby="summary-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Ringkasan Pengajuan</strong></h6>
                    <p><strong>Judul:</strong> Pengembangan Sistem AI untuk Otomasi Kampus</p>
                    <p><strong>Total Dana:</strong> Rp 250.000.000</p>
                    <p><strong>Ketua:</strong> Dr. Rini Handayani, M.Kom</p>
                    <p><strong>Status Kelengkapan:</strong> 40% (3 dari 6 persyaratan terpenuhi)</p>
                </div>
            </div>

            <!-- Histories Tab -->
            <div class="tab-pane fade" id="histories" role="tabpanel" aria-labelledby="histories-tab">
                <div class="card-body">
                    <h6 class="mb-3"><strong>Riwayat Perubahan</strong></h6>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Pengajuan Diterima</h6>
                                <p class="text-muted small">16 September 2025, 10:30</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Status Update</h6>
                                <p class="text-muted small">15 September 2025, 14:20</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-4">
        <button class="btn btn-primary btn-lg">
            <i class="bi bi-pencil"></i> Edit Pengajuan
        </button>
        <button class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-download"></i> Download Proposal
        </button>
        <a href="{{ route('hibah.index') }}" class="btn btn-outline-danger btn-lg">
            <i class="bi bi-arrow-left"></i> Kembali ke List
        </a>
    </div>
@endsection

<style>
    .timeline-item {
        display: flex;
        margin-bottom: 2rem;
    }

    .timeline-marker {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 1rem;
        margin-top: 0.25rem;
        flex-shrink: 0;
    }

    .timeline-content {
        flex: 1;
    }
</style>
