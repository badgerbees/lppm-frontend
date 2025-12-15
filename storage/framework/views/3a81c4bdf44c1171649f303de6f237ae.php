

<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Card Header -->
    <div class="card-header">
        <h3><i class="bi bi-box-arrow-in-right"></i> Login</h3>
        <p class="mb-0 mt-2" style="font-size: 0.9rem;">Masuk ke sistem LPPM</p>
    </div>

    <!-- Card Body -->
    <div class="card-body">
        <form class="needs-validation" novalidate>
            <!-- Email/NIDN Field -->
            <div class="mb-3">
                <label for="email" class="form-label">Email atau NIDN</label>
                <input 
                    type="email" 
                    class="form-control" 
                    id="email" 
                    placeholder="Masukkan email atau NIDN" 
                    required
                >
                <div class="invalid-feedback">
                    Silakan masukkan email atau NIDN yang valid.
                </div>
            </div>

            <!-- Password Field -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="password" 
                    placeholder="Masukkan password" 
                    required
                >
                <div class="invalid-feedback">
                    Silakan masukkan password.
                </div>
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input 
                    type="checkbox" 
                    class="form-check-input" 
                    id="remember" 
                    value="yes"
                >
                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <!-- Login Button -->
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

            <!-- Forgot Password Link -->
            <div class="text-center mt-3">
                <a href="<?php echo e(route('forgot-password')); ?>" class="text-decoration-none">
                    <small>Lupa password?</small>
                </a>
            </div>
        </form>
    </div>

    <!-- Card Footer -->
    <div class="auth-footer">
        Belum punya akun? <a href="#">Hubungi admin</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vyrgi\OneDrive\Documents\lppm-frontend\resources\views/auth/login.blade.php ENDPATH**/ ?>