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

        .btn-nav-login {
            background-color: #39AAA0;
            color: #ffffff !important;
            padding: 7px 16px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-nav-logout {
            background-color: #9c3030;
            color: #ffffff;
            border: none;
            padding: 7px 16px;
            border-radius: 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        /* AREA UTAMA */
        .container {
            width: 100%;
            max-width: 950px;
            margin: 30px auto;
            padding: 0 10px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 16px;
            gap: 12px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
            max-width: 420px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px;
            border: 1px solid #86d1ca;
            border-radius: 20px;
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #222;
        }

        .search-input:focus {
            outline: none;
            border-color: #39AAA0;
        }

        .btn-cari {
            background-color: #309285;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-reset {
            background-color: #ffffff;
            color: #222222;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-tambah {
            display: inline-block;
            background-color: #39AAA0;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 18px;
            border-radius: 20px;
        }

        .btn-tambah:hover {
            opacity: 0.92;
        }

        .alert-success {
            background-color: #e6fffb;
            border: 1px solid #39AAA0;
            color: #134e4a;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .empty-state {
            grid-column: 1 / -1;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px 16px;
            text-align: center;
            font-size: 13px;
            color: #444;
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
        .guru-card p {
            font-size: 11px;
            font-weight: 400;
            line-height: 1.35;
        }

        /* TEKS TEBAL */
        .tebal {
            font-weight: 700;
        }

        .card-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 8px;
        }

        .btn-edit {
            background-color: #309285;
            color: #ffffff;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 14px;
        }

        .btn-edit:hover {
            opacity: 0.92;
        }

        .btn-hapus {
            background-color: #9c3030;
            color: #ffffff;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 500;
            padding: 5px 12px;
            border-radius: 14px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">

            <div class="logo">
                <img src="<?php echo e(asset('images/logopplg.png')); ?>" alt="Logo PPLG">

                <div class="logo-text">
                    <h3>PPLG</h3>
                    <p>SMKN 4 TASIKMALAYA</p>
                </div>
            </div>

            <ul class="nav-menu">
                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.dataguru.index')); ?>" class="active">Data Guru</a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.about')); ?>">About</a>
                </li>

                <?php if(auth()->guard()->check()): ?>
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-nav-logout">Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('login')); ?>" class="btn-nav-login">Login</a>
                    </li>
                <?php endif; ?>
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

        <div class="toolbar">
            <form action="<?php echo e(route('admin.dataguru.index')); ?>" method="GET" class="search-form">
                <input
                    type="text"
                    name="q"
                    value="<?php echo e($search ?? request('q', '')); ?>"
                    placeholder="Cari"
                    class="search-input"
                >
                <button type="submit" class="btn-cari">Cari</button>
                <?php if(!empty($search ?? request('q'))): ?>
                    <a href="<?php echo e(route('admin.dataguru.index')); ?>" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('admin.dataguru.create')); ?>" class="btn-tambah">+ Tambah Guru</a>
            <?php endif; ?>
        </div>

        <section class="guru-grid">

            <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $guruId = is_array($guru) ? ($guru['id_guru'] ?? $loop->index) : ($guru->id_guru ?? $guru->id);

                    // Pakai 'nama_guru' sesuai kolom di tbl_guru (fallback ke 'nama' jika ada)
                    $namaGuru = is_array($guru)
                        ? ($guru['nama_guru'] ?? $guru['nama'] ?? '-')
                        : ($guru->nama_guru ?? $guru->nama ?? '-');

                    $nipRaw = trim((string) (is_array($guru) ? ($guru['nip'] ?? '') : ($guru->nip ?? '')));
                    $nipFormatted = $nipRaw === ''
                        ? '-'
                        : (preg_match('/^nip\.?\s*/i', $nipRaw)
                            ? preg_replace('/^nip\.?\s*/i', 'NIP. ', $nipRaw)
                            : 'NIP. ' . $nipRaw);

                    $namaMapel = is_array($guru)
                        ? (is_array($guru['mapel'] ?? null) ? ($guru['mapel']['nama_mapel'] ?? '') : ($guru['mapel'] ?? ''))
                        : ($guru->mapel?->nama_mapel ?? '');

                    $fotoGuru = is_array($guru) ? ($guru['foto'] ?? 'images/gurucowok.jpg') : ($guru->foto ?? 'images/gurucowok.jpg');
                ?>

                <div class="guru-card">
                    <img src="<?php echo e(asset($fotoGuru)); ?>" alt="<?php echo e($namaGuru); ?>">
                    <h3><?php echo e($namaGuru); ?></h3>
                    <h3><?php echo e($nipFormatted); ?></h3>
                    <?php if(!empty($namaMapel)): ?>
                        <p>
                            <span class="tebal"><?php echo e($namaMapel); ?></span>
                        </p>
                    <?php endif; ?>
                    

                    
                    <?php if(auth()->guard()->check()): ?>
                        <div class="card-actions">
                            <a href="<?php echo e(route('admin.dataguru.edit', $guruId)); ?>" class="btn-edit">Edit</a>
                            <form action="<?php echo e(route('admin.dataguru.destroy', $guruId)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus data guru ini?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    Data guru tidak ditemukan
                    <?php if(!empty($search ?? request('q'))): ?>
                        untuk kata kunci "<strong><?php echo e($search ?? request('q')); ?></strong>"
                    <?php endif; ?>
                    .
                </div>
            <?php endif; ?>

        </section>

    </main>

</body>
</html><?php /**PATH C:\laragon\www\Repo Naya\asas_naira_xipplg1_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>