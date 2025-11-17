<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> - Lamtama</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <style>
        :root {
            --primary-dark: #284240;
            --primary-light: #3a5c5a;
            --light-bg: #f7f7f7;
            --text-dark: #333333;
            --text-light: #555555;
            --white: #ffffff;
            --border-color: #e0e0e0;
            --input-bg: #f0f0f0;
        }
        .sidebar-nav ul { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav a { color: var(--white); text-decoration: none; display: block; padding: 12px 20px; }
        body { font-family: 'Inter', sans-serif; margin: 0; background: var(--light-bg); color: var(--text-dark); }
        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0; width: 250px; background: var(--primary-dark); color: var(--white); padding: 20px 0; box-sizing: border-box; border-right: 1px solid rgba(0,0,0,0.06);
        }
        .sidebar-header { padding: 0 20px 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .sidebar-header h2 { margin: 0; font-size: 1.2rem; color: var(--white); padding-left: 6px; font-weight:700; }
        .sidebar-nav a { display:flex; align-items:center; gap:12px; }
        .sidebar-nav a::before, .sidebar-nav a::marker { display:none !important; }
        .sidebar-nav a.active, .sidebar-nav a:hover { background: rgba(255,255,255,0.05); }
        .main-content { margin-left: 250px; padding: 28px; min-height: 100vh; box-sizing: border-box; }
        .page { max-width: 1100px; margin: 0 auto; }
        h1, h2 { color: var(--text-dark); }
        h1 { font-size: 1.75rem; margin: 0 0 16px 0; }
        .logout-button { background: transparent; border: none; color: var(--white); padding: 12px 20px; text-align: left; cursor: pointer; }
        @media (max-width: 768px) { .sidebar { position: relative; width: 100%; height: auto; } .main-content { margin-left: 0; padding: 16px; } }
        
        /* Enhanced Action Buttons */
        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: 1.5px solid;
            margin: 0 2px;
            background: white;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .action-btn i {
            font-size: 14px;
            margin: 0;
            position: relative;
            z-index: 2;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: currentColor;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.12;
            transition: width 0.4s ease, height 0.4s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .action-btn:hover::before {
            width: 120%;
            height: 120%;
        }

        .action-btn:active {
            transform: translateY(0);
        }

        .action-btn.view-btn {
            color: #3b82f6;
            border-color: #3b82f6;
        }
        .action-btn.view-btn:hover {
            color: #2563eb;
            border-color: #2563eb;
        }

        .action-btn.edit-btn {
            color: #f59e0b;
            border-color: #f59e0b;
        }
        .action-btn.edit-btn:hover {
            color: #d97706;
            border-color: #d97706;
        }

        .action-btn.delete-btn {
            color: #ef4444;
            border-color: #ef4444;
        }
        .action-btn.delete-btn:hover {
            color: #dc2626;
            border-color: #dc2626;
        }

        /* Ensure action buttons align horizontally even without Bootstrap */
        .actions-inline {
            display: inline-flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            width: 100%;
        }
        .actions-inline-form { display: inline-flex; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Lamtama Admin</h2>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a></li>
                <li><a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">Orders</a></li>
                <li><a href="<?php echo e(route('admin.customers.index')); ?>" class="<?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>">Customers</a></li>
                <li><a href="<?php echo e(route('admin.packages.index')); ?>" class="<?php echo e(request()->routeIs('admin.packages.*') ? 'active' : ''); ?>">Packages</a></li>
                <li><a href="<?php echo e(route('admin.coffins.index')); ?>" class="<?php echo e(request()->routeIs('admin.coffins.*') ? 'active' : ''); ?>">Coffins</a></li>
                <li><a href="<?php echo e(route('admin.funerals.index')); ?>" class="<?php echo e(request()->routeIs('admin.funerals.*') ? 'active' : ''); ?>">Funeral Services</a></li>
                <li><a href="<?php echo e(route('admin.ambulances.index')); ?>" class="<?php echo e(request()->routeIs('admin.ambulances.*') ? 'active' : ''); ?>">Ambulances</a></li>
                <li><a href="<?php echo e(route('admin.contacts.index')); ?>" class="<?php echo e(request()->routeIs('admin.contacts.*') ? 'active' : ''); ?>">Contact</a></li>
                <li><a href="<?php echo e(route('admin.consultations.index')); ?>" class="<?php echo e(request()->routeIs('admin.consultations.*') ? 'active' : ''); ?>">Requests</a></li>
                <li><a href="<?php echo e(route('admin.testimonials.index')); ?>" class="<?php echo e(request()->routeIs('admin.testimonials.*') ? 'active' : ''); ?>">Testimonials</a></li>
                <li><a href="<?php echo e(route('admin.faqs.index')); ?>" class="<?php echo e(request()->routeIs('admin.faqs.*') ? 'active' : ''); ?>">FAQs</a></li>
                <li><a href="<?php echo e(route('admin.credentials.setup')); ?>" class="<?php echo e(request()->routeIs('admin.credentials.*') ? 'active' : ''); ?>"><i class="fas fa-lock"></i> Admin Credentials</a></li>
            </ul>
        </nav>
        <form class="logout-form" method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <main class="main-content">
        <!-- Top Navigation -->
        <div class="bg-white shadow mb-6">
            <div class="page">
                <div style="display:flex; justify-content:space-between; align-items:center; padding:18px 0;">
                    <h1 class=""><?php echo $__env->yieldContent('header', 'Dashboard'); ?></h1>
                    <div>
                        <span style="margin-right:12px;"><?php echo e(Auth::user()->name); ?></span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="page">
            <?php if(session('success')): ?>
                <div style="background:#ecfdf5;border:1px solid #bbf7d0;color:#166534;padding:12px;border-radius:6px;margin-bottom:12px;"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div style="background:#fff1f2;border:1px solid #fecaca;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:12px;"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\lamtama-app\resources\views/layouts/admin.blade.php ENDPATH**/ ?>