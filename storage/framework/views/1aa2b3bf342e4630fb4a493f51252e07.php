<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - SMK PGRI 5 Jember</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand" style="display: flex; align-items: center; gap: 15px;">
                <!-- Logo -->
                <img src="https://esemkaprima.com/assets/image/banner/main2.png"
                     alt="Logo SMK PGRI 5 Jember"
                     style="height: 45px; width: auto; object-fit: contain;">

                <!-- Text -->
                <span style="font-size: 20px; font-weight: 700; letter-spacing: 0.5px;">
                    SMK PGRI 5 JEMBER
                </span>
            </div>

            <div class="navbar-menu">
                <a href="<?php echo e(route('home')); ?>">Home</a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-register">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php if(session('success')): ?>
        <div class="container">
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div class="container">
            <div class="alert alert-error">
                <?php echo e(session('error')); ?>

            </div>
        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 SMK PGRI 5 Jember. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php /**PATH /data/data/com.termux/files/home/ekskul-smk/resources/views/layouts/app.blade.php ENDPATH**/ ?>