<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<div class="row align-items-center min-vh-75">
    <div class="col-lg-6 order-2 order-lg-1">
        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill mb-3">☕ Best Coffee in Town</span>
        <h1 class="display-3 fw-bold mb-3" style="color: var(--coffee-dark); line-height: 1.2;">
            Start Your Day <br> With <span style="color: var(--coffee-primary);">Good Coffee.</span>
        </h1>
        <p class="lead text-muted mb-4">
            Nikmati biji kopi pilihan terbaik nusantara yang diseduh oleh barista profesional.
            Suasana nyaman, rasa tak terlupakan.
        </p>
        <div class="d-flex gap-3">
            <a href="<?php echo e(route('menu')); ?>" class="btn btn-primary-custom px-5 py-3 rounded-pill fw-bold shadow-lg">
                Pesan Sekarang
            </a>
            <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-dark px-5 py-3 rounded-pill fw-bold">
                Gabung Member
            </a>
            <?php endif; ?>
        </div>

        <div class="mt-5 d-flex gap-5">
            <div>
                <h4 class="fw-bold mb-0">5k+</h4>
                <small class="text-muted">Happy Customers</small>
            </div>
            <div>
                <h4 class="fw-bold mb-0">50+</h4>
                <small class="text-muted">Menu Variants</small>
            </div>
            <div>
                <h4 class="fw-bold mb-0">4.9</h4>
                <small class="text-muted">Average Rating</small>
            </div>
        </div>
    </div>
    <div class="col-lg-6 order-1 order-lg-2 mb-5 mb-lg-0 text-center">
        <div class="position-relative">
            <div class="bg-light rounded-circle position-absolute top-50 start-50 translate-middle" style="width: 400px; height: 400px; z-index: -1; background-color: #F0E6D2 !important;"></div>
            <img src="https://img.freepik.com/free-photo/cup-coffee-with-heart-drawn-foam_1286-70.jpg" class="img-fluid rounded-4 shadow-lg transform-hover" style="width: 80%; transform: rotate(-5deg);" alt="Coffee Hero">
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dimas Pratama\Documents\!Tugas Kuliah\SEMESTER 5\Pemrograman Web Lanjut\TB\rasanusantara\resources\views/welcome.blade.php ENDPATH**/ ?>