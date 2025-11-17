<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamtama Staff Portal - Masuk</title>
    <style>
        /* Variabel Warna: Dignified Palette (Sama dengan Homepage) */
        :root {
            --primary: #284240; /* Deep Forest Green - Berwibawa */
            --secondary: #c8b8aa; /* Soft Gold/Beige - Hangat & Aksen */
            --light-bg: #f7f7f7; /* Putih Gading - Banyak Whitespace */
            --text-dark: #333333;
            --white: #ffffff;
        }

        /* Global Styling */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-bg); 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-dark);
        }
        
        h2 {
            font-family: 'Georgia', serif; 
            color: var(--primary);
        }
        
        a {
            text-decoration: none;
            color: var(--secondary);
            transition: color 0.3s;
        }

        a:hover {
            color: var(--primary);
        }

        /* Gaya Kontainer Login */
        .login-container {
            background-color: var(--white);
            padding: 50px;
            border-radius: 15px; /* Kurva Lembut */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Shadow elegan */
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        /* Gaya Header */
        .login-header {
            margin-bottom: 40px;
        }

        .login-header h2 {
            font-size: 2.2em;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .login-header p {
            color: #777;
            font-size: 1em;
        }

        /* Gaya Form */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Gaya Input */
        .input-group {
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9em;
            color: var(--text-dark);
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px; /* Kurva Lembut pada Input */
            box-sizing: border-box;
            font-size: 1em;
            background-color: var(--light-bg);
            transition: border-color 0.3s, background-color 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary);
            background-color: var(--white);
            outline: none;
            box-shadow: 0 0 5px rgba(40, 66, 64, 0.1);
        }

        /* Tombol */
        .button-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 5px;
        }

        .forgot-password {
            font-size: 0.85em;
            text-align: right;
        }
        
        .login-button {
            background-color: var(--primary);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s;
            box-shadow: 0 4px 10px rgba(40, 66, 64, 0.2);
        }

        .login-button:hover {
            background-color: #3f6865;
        }

        /* Gaya Footer */
        .login-footer {
            margin-top: 40px;
            font-size: 0.8em;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h2>Lamtama Staff Portal</h2>
            <p>Masuk untuk mengakses Aplikasi Manajemen Usaha Pemakaman</p>
        </div>

        <form class="login-form" method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #ef4444;">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p style="margin: 0.5rem 0; font-size: 0.95rem;"><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if($errors->has('database')): ?>
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0,0,0,0.1); font-size: 0.85rem;">
                        <strong>Fix:</strong> Make sure MySQL service is running. Open Laragon and click Start.
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="input-group">
                <label for="username">Nama Pengguna (NIP/ID)</label>
                <input type="text" id="username" name="username" required placeholder="Masukkan ID Staf Anda">
            </div>

            <div class="input-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan Kata Sandi">
            </div>
            
            <div class="button-area">
                <div class="forgot-password">
                    <a href="#">Lupa Kata Sandi Anda?</a>
                </div>
            </div>

            <button type="submit" class="login-button">Masuk ke Sistem</button>
        </form>
        
        <div class="login-footer">
            &copy; 2025 Lamtama Funeral Service. <a href="index.html" style="color: #999;">Kembali ke Homepage</a>
        </div>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\lamtama-app\resources\views/login/index.blade.php ENDPATH**/ ?>