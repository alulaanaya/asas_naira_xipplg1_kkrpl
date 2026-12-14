<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PPLG</title>

    <!-- Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #B8E9E5;
            color: #222;
        }

        /* NAVBAR */
        header {
            background-color: white;
            padding: 12px 30px;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 35px;
            height: 40px;
            object-fit: contain;
        }

        .logo h3 {
            font-size: 18px;
            color: #000000;
        }

        .logo p {
            font-size: 9px;
            font-weight: bold;
        }

        /* NAVIGASI */
        .nav-menu {
            display: flex;
            list-style: none;
            align-items: center;
            gap: 25px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #222;
            font-size: 14px;
        }

        .nav-menu a.active {
            background-color: #39AAA0;
            color: white;
            padding: 9px 20px;
            border-radius: 20px;
        }

        /* AREA UTAMA */
        .container {
            width: 100%;
            max-width: 950px;
            margin: 30px auto;
            padding: 0 10px;
        }

        .alert-success {
            background-color: #ffffff;
            color: #176e69;
            padding: 10px 16px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 13px;
            font-weight: 600;
        }

        /* GRID DATA GURU */
        .guru-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        /* CARD GURU */
        .guru-card {
            background-color: white;
            width: 100%;
            min-height: 185px;
            border-radius: 12px;
            padding: 12px 8px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;

            text-align: center;
        }

        /* FOTO GURU */
        .guru-card img {
            width: 82px;
            height: 82px;
            object-fit: cover;
            object-position: top;
            border-radius: 0;
            margin-bottom: 8px;
        }

        /* NAMA GURU */
        .guru-card h3 {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.35;
            margin-bottom: 6px;
        }

        /* KETERANGAN GURU */
        .guru-card p.nip {
            font-size: 11px;
            font-weight: 400;
            line-height: 1.35;
        }

        /* TEKS TEBAL */
        .tebal {
            font-weight: 700;
            font-size: 17px;
        }

        /* TOMBOL EDIT */
        .btn-edit {
            margin-top: 10px;
            background-color: #39AAA0;
            color: white;
            text-decoration: none;
            padding: 5px 14px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-edit:hover {
            background-color: #2b8980;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <div class="logo">
                    <img src="images/logopplg.png" alt="">
            <div>
                <h3>PPLG</h3>
                <p>SMKN 4 TASIKMALAYA</p>
            </div>
        </div>

            <ul class="nav-menu">
    <li>
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
    </li>

    <li>
        <a href="<?php echo e(url('/dataguru')); ?>" class="active">Data Guru</a>
    </li>

    <li>
        <a href="<?php echo e(url('/about')); ?>">About</a>
    </li>
</ul>

        </nav>
    </header>

    <!-- KONTEN DATA GURU -->
    <main class="container">

        <?php if(session('success')): ?>
            <div class="alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
            <div style="display: flex; justify-content: flex-end; margin-bottom: 14px;">
                <a href="<?php echo e(route('admin.dataguru.create')); ?>" class="btn-edit" style="margin-top: 0; padding: 8px 18px;">
                    + Tambah Guru
                </a>
            </div>
        <?php endif; ?>

        <section class="guru-grid">
            <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="guru-card">
                    <img src="<?php echo e(asset($guru['foto'])); ?>" alt="<?php echo e($guru['nama']); ?>">
                    <h3><span class="tebal"><?php echo e($guru['nama']); ?></span></h3>
                    <p class="nip"><?php echo e($guru['nip']); ?></p>
                    <p>
                        <span class="tebal"><?php echo e($guru['jabatan']); ?></span>
                        <?php if(!empty($guru['mapel'])): ?>
                            <br><?php echo e($guru['mapel']); ?>

                        <?php endif; ?>
                    </p>

                    <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                        <a href="<?php echo e(route('admin.dataguru.edit', $index)); ?>" class="btn-edit">Edit</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\project-asas_naira_xipplg1_kkrpl-laravel13\resources\views/dataguru.blade.php ENDPATH**/ ?>