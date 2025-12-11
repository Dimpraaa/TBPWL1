

<?php $__env->startSection('title', 'Pesanan Saya'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="fw-bold mb-4">Riwayat Pesanan</h2>

<?php if(session('success')): ?>
<div class="alert alert-success rounded-3 mb-4">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">ID Pesanan: #<?php echo e($order->id); ?></span>
                    <br>
                    <small class="text-muted"><?php echo e($order->created_at->format('d M Y, H:i')); ?></small>
                </div>
                <div>
                    <?php if($order->status == 'pending'): ?>
                    <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    <?php elseif($order->status == 'paid'): ?>
                    <span class="badge bg-info">Dibayar</span>
                    <?php elseif($order->status == 'completed'): ?>
                    <span class="badge bg-success">Selesai</span>
                    <?php else: ?>
                    <span class="badge bg-danger">Dibatalkan</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div class="d-flex align-items-center">
                            <?php if($item->product): ?>
                            <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" width="50" class="rounded me-3">
                            <div>
                                <h6 class="mb-0"><?php echo e($item->product->name); ?></h6>
                                <small class="text-muted"><?php echo e($item->quantity); ?> x Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></small>
                            </div>
                            <?php else: ?>
                            <span class="text-danger">Produk dihapus</span>
                            <?php endif; ?>
                        </div>
                        <span class="fw-bold">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></span>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="fw-bold">Total Total</span>
                    <span class="h5 fw-bold text-primary mb-0">Rp <?php echo e(number_format($order->total_price, 0, ',', '.')); ?></span>
                </div>
            </div>
            <?php if($order->status == 'pending'): ?>
            <div class="card-footer bg-white border-0 py-3">
                <button class="btn btn-outline-success w-100 rounded-pill">Konfirmasi Pembayaran (WA)</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12 text-center py-5">
        <h4 class="text-muted">Belum ada riwayat pesanan</h4>
        <a href="<?php echo e(route('menu')); ?>" class="btn btn-primary-custom rounded-pill mt-3 px-4">Pesan Sekarang</a>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dimas Pratama\Documents\!Tugas Kuliah\SEMESTER 5\Pemrograman Web Lanjut\TB\rasanusantara\resources\views/my_orders.blade.php ENDPATH**/ ?>