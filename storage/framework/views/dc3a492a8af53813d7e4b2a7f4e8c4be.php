

<?php $__env->startSection('title', 'Pengajuan Hibah Penelitian'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="bi bi-gift-fill"></i> Pengajuan Hibah Penelitian</h1>
        <p>Lengkapi form di bawah untuk mengajukan hibah penelitian Anda</p>
    </div>

    <div class="row">
        <!-- Main Form -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <form class="needs-validation" novalidate>
                        <!-- ROW 1: Skema Hibah & Roadmap -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="skemaHibah" class="form-label"><strong>Skema Hibah</strong></label>
                                <select class="form-select" id="skemaHibah" required>
                                    <option selected disabled value="">Pilih kelompok skema</option>
                                    <option>Penelitian Dasar</option>
                                    <option>Penelitian Terapan</option>
                                    <option>Pengembangan Produk</option>
                                    <option>Penelitian Unggulan</option>
                                </select>
                                <small class="text-muted d-block mt-1">Deskripsi skema</small>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="roadmapUniversitas" class="form-label"><strong>Roadmap Universitas</strong></label>
                                <select class="form-select" id="roadmapUniversitas" required>
                                    <option selected disabled value="">Pilih roadmap</option>
                                    <option>Roadmap Abstrak</option>
                                    <option>Roadmap Riset</option>
                                    <option>Roadmap Pengembangan</option>
                                </select>
                            </div>
                        </div>

                        <!-- ROW 2: Target TKT & Fokus Riset -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="targetTKT" class="form-label"><strong>Target TKT</strong></label>
                                <select class="form-select" id="targetTKT" required>
                                    <option selected disabled value="">Pilih TKT</option>
                                    <option value="tkt1">TKT Deskripsi</option>
                                    <option value="tkt2">TKT Riset</option>
                                    <option value="tkt3">TKT Implementasi</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="fokusFakultas" class="form-label"><strong>Fokus Riset Fakultas</strong></label>
                                <select class="form-select" id="fokusFakultas" required>
                                    <option selected disabled value="">Pilih Fokus Riset --</option>
                                    <option>Teknologi Informasi</option>
                                    <option>Sustainability</option>
                                    <option>Kesehatan Masyarakat</option>
                                </select>
                            </div>
                        </div>

                        <!-- ROW 3: Tema Hibah & Tema Prodi -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="temaHibah" class="form-label"><strong>Tema Hibah</strong></label>
                                <div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="temaHibah" id="simulasi" value="simulasi">
                                        <label class="form-check-label" for="simulasi">Simulasi</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="temaProdi" class="form-label"><strong>Tema Prodi</strong></label>
                                <select class="form-select" id="temaProdi" required>
                                    <option selected disabled value="">Pilih Tema Prodi --</option>
                                    <option>Tema 1</option>
                                    <option>Tema 2</option>
                                    <option>Tema 3</option>
                                </select>
                            </div>
                        </div>

                        <!-- ROW 4: Tema Riset & Subtema -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="temaProdi2" class="form-label"><strong>Tema Prodi</strong></label>
                                <select class="form-select" id="temaProdi2" required>
                                    <option selected disabled value="">Pilih Tema Prodi</option>
                                    <option>Teknologi</option>
                                    <option>Bisnis</option>
                                    <option>Sosial</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="subtemaProdi" class="form-label"><strong>Subtema Prodi</strong></label>
                                <select class="form-select" id="subtemaProdi" required>
                                    <option selected disabled value="">Pilih Subtema Prodi</option>
                                    <option>Subtema A</option>
                                    <option>Subtema B</option>
                                    <option>Subtema C</option>
                                </select>
                            </div>
                        </div>

                        <!-- Judul Hibah -->
                        <div class="mb-4">
                            <label for="judulHibah" class="form-label"><strong>Judul</strong></label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="judulHibah" 
                                placeholder="Tuliskan judul hibah"
                                maxlength="200"
                                required
                            >
                            <small class="text-muted">Judul max 14 kata</small>
                        </div>

                        <!-- Abstrak -->
                        <div class="mb-4">
                            <label for="abstrak" class="form-label"><strong>Abstrak</strong></label>
                            <textarea 
                                class="form-control" 
                                id="abstrak" 
                                rows="5" 
                                placeholder="Simulasi penelitian hibah sagt 2025"
                                required
                            ></textarea>
                            <small class="text-muted d-block mt-1">Body # | Max 250, Min 400</small>
                        </div>

                        <!-- Proposal & Dokumen URLs -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="proposalURL" class="form-label"><strong>Proposal (URL)</strong></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="proposalURL" 
                                    placeholder="Substansi"
                                >
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="dokumenURL" class="form-label"><strong>Dokumen (URL)</strong></label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="dokumenURL" 
                                    placeholder="Dokumen URL"
                                >
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Submit
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                            <a href="<?php echo e(route('hibah.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-3">
            <div class="card bg-light border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Panduan</h6>
                </div>
                <div class="card-body">
                    <p class="small"><strong>Persyaratan:</strong></p>
                    <ul class="small mb-3">
                        <li>Judul yang jelas</li>
                        <li>Abstrak detail</li>
                        <li>URL proposal & dokumen</li>
                    </ul>
                    <p class="small"><strong>Verifikasi:</strong> 5-7 hari kerja</p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/hibah/create.blade.php ENDPATH**/ ?>