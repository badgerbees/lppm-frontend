

<?php $__env->startSection('title', 'List Hibah Penelitian'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-gift-fill"></i> List Hibah Penelitian</h1>
            <p>Kelola pengajuan hibah internal Anda</p>
        </div>
    </div>

    <!-- Active Hibah Info Card -->
    <div class="card mb-4 border-primary">
        <div class="card-body">
            <h6 class="card-title text-primary"><i class="bi bi-info-circle-fill"></i> Hibah Genap 2026-2027</h6>
            <p class="mb-2"><strong>Periode:</strong> Sedang berlangsung mulai tanggal <strong>Selasa, 16 September 2025</strong> - Rabu, <strong>17 September 2025</strong></p>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('hibah.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Apply Hibah
                </a>
                <button class="btn btn-outline-secondary">
                    <i class="bi bi-calendar-event"></i> Tanggal Pending
                </button>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="Cari hibah..."
                    id="searchInput"
                >
            </div>
        </div>
        <div class="col-md-4">
            <select class="form-select" id="filterStatus">
                <option value="">Semua Status</option>
                <option value="draft">Draft</option>
                <option value="pending">Menunggu Verifikasi</option>
                <option value="approved">Disetujui</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>
        <div class="col-md-4">
            <select class="form-select" id="filterYear">
                <option value="">Semua Tahun</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
            </select>
        </div>
    </div>

    <!-- Hibah Table Card -->
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Hibah</h5>
            <small>5 entries</small>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="hibahTable">
                    <thead class="table-light">
                        <tr>
                            <th><strong>Judul Hibah</strong></th>
                            <th><strong>Tanggal Pengajuan</strong></th>
                            <th><strong>Status</strong></th>
                            <th><strong>Aksi</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Hibah 1 -->
                        <tr>
                            <td>
                                <strong>Artificial Intelligence untuk Healthcare</strong>
                                <br><small class="text-muted">Skema: Internal Research</small>
                            </td>
                            <td>
                                <small>15 September 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo e(route('hibah.show', ['id' => 1])); ?>" class="btn btn-outline-primary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button class="btn btn-outline-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Hibah 2 -->
                        <tr>
                            <td>
                                <strong>Blockchain untuk Supply Chain Management</strong>
                                <br><small class="text-muted">Skema: BPPTN</small>
                            </td>
                            <td>
                                <small>15 September 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="bi bi-hourglass-split"></i> Pending
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Hibah 3 -->
                        <tr>
                            <td>
                                <strong>Internet of Things untuk Smart City</strong>
                                <br><small class="text-muted">Skema: Teknologi Tepat Guna</small>
                            </td>
                            <td>
                                <small>14 September 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-exclamation-circle"></i> Review
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Hibah 4 -->
                        <tr>
                            <td>
                                <strong>Machine Learning untuk Prediksi Penyakit</strong>
                                <br><small class="text-muted">Skema: Internal Research</small>
                            </td>
                            <td>
                                <small>13 September 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Disetujui
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Hibah 5 -->
                        <tr>
                            <td>
                                <strong>Cloud Computing untuk E-Government</strong>
                                <br><small class="text-muted">Skema: BPPTN</small>
                            </td>
                            <td>
                                <small>12 September 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle"></i> Ditolak
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-light">
            <div class="row align-items-center">
                <div class="col-auto">
                    <small class="text-muted">Showing 5 entries</small>
                </div>
                <div class="col-auto ms-auto">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item disabled">
                <a class="page-link" href="#">Sebelumnya</a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link" href="#">Selanjutnya</a>
            </li>
        </ul>
    </nav>

    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Table filtering
                const searchInput = document.getElementById('searchInput');
                const table = document.getElementById('hibahTable');

                searchInput.addEventListener('keyup', function () {
                    const filter = searchInput.value.toLowerCase();
                    const rows = table.querySelectorAll('tbody tr');

                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(filter) ? '' : 'none';
                    });
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/hibah/index.blade.php ENDPATH**/ ?>