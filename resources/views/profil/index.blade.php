@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="bi bi-person-circle"></i> Profil</h1>
        <p>Kelola data profil dan informasi pribadi Anda</p>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-3">
                        <img src="https://via.placeholder.com/120" alt="Profile" class="img-fluid rounded-circle" width="120">
                    </div>
                    <h5 class="card-title mb-1">Dr. Rini Handayani</h5>
                    <p class="text-muted mb-3">Dosen Tetap</p>
                    <div class="text-start mb-3">
                        <small>
                            <strong>NIDN:</strong> 0012345678<br>
                            <strong>NIP:</strong> 19800515 200801 2 001<br>
                            <strong>Email:</strong> rini.handayani@univ.ac.id<br>
                            <strong>Phone:</strong> +62 812-3456-7890
                        </small>
                    </div>
                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#editModal">
                        <i class="bi bi-pencil"></i> Edit Profil
                    </button>
                </div>
            </div>

            <!-- Statistik Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small>Penelitian Aktif</small>
                            <strong>8</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small>Total Publikasi</small>
                            <strong>15</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small>HKI Terdaftar</small>
                            <strong>4</strong>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <small>Hibah Diterima</small>
                            <strong>12</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Form -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <form class="needs-validation" novalidate>
                        <!-- Nama Lengkap -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" value="Dr. Rini Handayani" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="gelar" class="form-label">Gelar Akademik</label>
                                <input type="text" class="form-control" id="gelar" value="Dr." disabled>
                            </div>
                        </div>

                        <!-- NIDN & NIP -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nidn" class="form-label">NIDN</label>
                                <input type="text" class="form-control" id="nidn" value="0012345678" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="nip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="nip" value="19800515 200801 2 001" disabled>
                            </div>
                        </div>

                        <!-- Fakultas & Program Studi -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fakultas" class="form-label">Fakultas</label>
                                <input type="text" class="form-control" id="fakultas" value="Fakultas Sains dan Teknologi" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="prodi" class="form-label">Program Studi</label>
                                <input type="text" class="form-control" id="prodi" value="Teknik Informatika" disabled>
                            </div>
                        </div>

                        <!-- Email & Phone -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" value="rini.handayani@univ.ac.id" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="phone" value="+62 812-3456-7890" disabled>
                            </div>
                        </div>

                        <!-- Pendidikan Terakhir -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                                <input type="text" class="form-control" id="pendidikan" value="S3 (Doktor)" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="universitas" class="form-label">Universitas</label>
                                <input type="text" class="form-control" id="universitas" value="Universitas Terkemuka" disabled>
                            </div>
                        </div>

                        <!-- Spesialisasi -->
                        <div class="mb-3">
                            <label for="spesialisasi" class="form-label">Spesialisasi/Bidang Keahlian</label>
                            <input type="text" class="form-control" id="spesialisasi" value="Artificial Intelligence, Machine Learning, Data Science" disabled>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Rumah</label>
                            <textarea class="form-control" id="alamat" rows="3" disabled>Jl. Teknologi No. 123, Blok A, Jakarta Timur 13210</textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="bi bi-pencil"></i> Edit Profil
                            </button>
                            <button type="button" class="btn btn-outline-secondary">
                                <i class="bi bi-eye"></i> Lihat CV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="editNama" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="editNama" value="Dr. Rini Handayani" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editGelar" class="form-label">Gelar Akademik *</label>
                                <input type="text" class="form-control" id="editGelar" value="Dr." required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="editEmail" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="editEmail" value="rini.handayani@univ.ac.id" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editPhone" class="form-label">Nomor Telepon *</label>
                                <input type="tel" class="form-control" id="editPhone" value="+62 812-3456-7890" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="editFakultas" class="form-label">Fakultas</label>
                                <input type="text" class="form-control" id="editFakultas" value="Fakultas Sains dan Teknologi">
                            </div>
                            <div class="col-md-6">
                                <label for="editProdi" class="form-label">Program Studi</label>
                                <input type="text" class="form-control" id="editProdi" value="Teknik Informatika">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editSpesialisasi" class="form-label">Spesialisasi/Bidang Keahlian</label>
                            <input type="text" class="form-control" id="editSpesialisasi" value="Artificial Intelligence, Machine Learning, Data Science">
                        </div>
                        <div class="mb-3">
                            <label for="editAlamat" class="form-label">Alamat Rumah</label>
                            <textarea class="form-control" id="editAlamat" rows="3">Jl. Teknologi No. 123, Blok A, Jakarta Timur 13210</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="fotoProfil" class="form-label">Upload Foto Profil</label>
                            <input type="file" class="form-control" id="fotoProfil" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maksimal 2 MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
