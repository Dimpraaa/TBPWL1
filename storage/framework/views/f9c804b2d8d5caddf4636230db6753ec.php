<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeSpace - <?php echo $__env->yieldContent('title'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --coffee-primary: #6F4E37;
            /* Warna Biji Kopi */
            --coffee-dark: #4B3621;
            /* Espresso */
            --coffee-light: #D2B48C;
            /* Latte */
            --coffee-cream: #F5F5DC;
            /* Cream background */
            --text-dark: #2C2C2C;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F9F7F2;
            /* Warna kertas/cream lembut */
            color: var(--text-dark);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            /* Font Elegan */
        }

        /* Navbar Styling */
        .navbar {
            background-color: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .navbar-brand {
            font-size: 1.5rem;
            color: var(--coffee-primary) !important;
        }

        /* Button Custom Coffee Style */
        .btn-primary-custom {
            background-color: var(--coffee-primary);
            border: 2px solid var(--coffee-primary);
            color: white;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--coffee-primary);
            color: var(--coffee-primary);
        }

        .btn-outline-custom:hover {
            background-color: var(--coffee-primary);
            color: white;
        }

        /* Card Product Style */
        .card-product {
            border: none;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(111, 78, 55, 0.15);
            /* Bayangan coklat halus */
        }

        .price-tag {
            color: var(--coffee-primary);
            font-weight: 700;
            font-size: 1.2rem;
            font-family: 'Playfair Display', serif;
        }

        /* Form Inputs */
        .form-control,
        .form-select {
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
        }

        .form-control:focus {
            border-color: var(--coffee-light);
            box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(url('/')); ?>">
                <i class="fas fa-mug-hot me-2"></i>CoffeeSpace
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('menu')); ?>">Our Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('cart.show')); ?>">
                            <i class="fas fa-shopping-bag"></i> Cart
                            <?php if(session('cart')): ?>
                            <span class="badge bg-danger rounded-pill"><?php echo e(count(session('cart'))); ?></span>
                            <?php endif; ?>
                        </a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('orders.index')); ?>">History</a></li>

                    <?php if(auth()->user()->role === 'admin'): ?>
                    <li class="nav-item"><a class="btn btn-sm btn-dark text-white ms-2 px-3 rounded-pill" href="/admin/dashboard">Admin Space</a></li>
                    <?php endif; ?>

                    <li class="nav-item"><a class="nav-link text-danger ms-3" href="<?php echo e(route('logout')); ?>">Logout</a></li>
                    <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Sign In</a></li>
                    <li class="nav-item"><a class="btn btn-primary-custom px-4 rounded-pill" href="<?php echo e(route('register')); ?>">Join Member</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5" style="min-height: 80vh;">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <footer class="bg-white py-4 text-center border-top mt-auto">
        <div class="container">
            <p class="mb-0 text-muted small">&copy; 2024 CoffeeSpace. Brewed with ❤️</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH C:\Users\Dimas Pratama\Documents\!Tugas Kuliah\SEMESTER 5\Pemrograman Web Lanjut\TB\rasanusantara\resources\views/layouts/app.blade.php ENDPATH**/ ?>