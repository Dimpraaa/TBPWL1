

<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Selamat Datang Kembali! 👋</h4>
                <p class="text-muted small mb-0">Silakan login untuk memesan makanan</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php if($errors->any()): ?>
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                <div class="alert alert-success rounded-3 mb-4">
                    <?php echo e(session('success')); ?>

                </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0 py-2" id="email" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <a href="<?php echo e(route('password.request')); ?>" class="small text-decoration-none text-warning fw-bold">Lupa Password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-start-0 py-2" id="password" placeholder="******" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold shadow-sm">MASUK KE COFFEESPACE</button>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 border-0">
                <p class="mb-0 small">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-decoration-none fw-bold text-warning">Daftar disini</a></p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dimas Pratama\Documents\!Tugas Kuliah\SEMESTER 5\Pemrograman Web Lanjut\TB\rasanusantara\resources\views/auth/login.blade.php ENDPATH**/ ?>