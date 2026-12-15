<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PPLG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Pengaturan dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #b8e9e5;
            color: #333;
        }

        /* Navbar */
        header {
            background-color: white;
            padding: 12px 30px;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Logo */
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

        /* Menu navigasi */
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
            background-color: #39aaa0;
            color: white;
            padding: 9px 20px;
            border-radius: 20px;
        }

        .btn-nav-login {
            background-color: #39aaa0;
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

        .btn-nav-logout:hover {
            opacity: 0.92;
        }

        /* Dashboard */
        .dashboard {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        /* Pengenalan PPLG */
        .intro {
            display: flex;
            align-items: stretch;
            gap: 15px;
            margin-bottom: 18px;
        }

        .intro-text {
            background-color: white;
            padding: 18px;
            border-radius: 12px;
            flex: 1.2;
        }

        .intro-image {
            flex: 1;
        }

        .intro-image img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
        }

        .intro-text h2 {
            color: #176e69;
            font-size: 22px;
            border-bottom: 3px solid #39aaa0;
            padding-bottom: 7px;
            margin-bottom: 10px;
        }

        .intro-text p {
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .intro-text p:first-of-type {
            font-weight: bold;
        }

        /* Fasilitas jurusan */
        .facilities {
            display: flex;
            align-items: stretch;
            gap: 15px;
        }

        .facility-info {
            background-color: white;
            padding: 18px;
            border-radius: 12px;
            flex: 1.2;
        }

        .facility-info h2 {
            color: #176e69;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .facility-cards {
            display: flex;
            gap: 12px;
        }

        .facility-card {
            flex: 1;
            background-color: #39aaa0;
            color: white;
            padding: 15px 10px;
            border-radius: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .facility-card h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .facility-card p {
            font-size: 12px;
            line-height: 1.5;
        }

        /* Foto ruang praktik */
        .facility-image {
            flex: 1;
            background-color: #39aaa0;
            border-radius: 12px;
            overflow: hidden;
            text-align: center;
        }

        .facility-image img {
            width: 100%;
            height: 145px;
            object-fit: cover;
        }

        .facility-image h3 {
            color: white;
            font-size: 14px;
            padding: 15px;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header>
        <nav class="navbar">

            <div class="logo">
                <img src="<?php echo e(asset('images/logopplg.png')); ?>" alt="Logo PPLG">

                <div>
                    <h3>PPLG</h3>
                    <p>SMKN 4 TASIKMALAYA</p>
                </div>
            </div>

            <ul class="nav-menu">
                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="active">Dashboard</a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.dataguru.index')); ?>">Data Guru</a>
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

    <!-- Konten Dashboard -->
    <main class="dashboard">

        <!-- Pengenalan PPLG -->
        <section class="intro">

            <div class="intro-text">
                <h2>APA ITU PPLG?</h2>

                <p>
                    PENGEMBANGAN PERANGKAT LUNAK DAN
                    GIM (PPLG)
                </p>

                <p>
                    PPLG yang sebelumnya dikenal dengan istilah
                    Rekayasa Perangkat Lunak (RPL) merupakan
                    program keahlian di Sekolah Menengah Kejuruan
                    (SMK) yang berfokus pada pengembangan
                    perangkat lunak dan game.
                </p>
            </div>

            <div class="intro-image">
                <img src="<?php echo e(asset('images/posterpplg.jpg')); ?>" alt="">
            </div>

        </section>

        <!-- Laboratorium dan Fasilitas -->
        <section class="facilities">

            <div class="facility-info">

                <h2>Laboratorium & Fasilitas Jurusan</h2>

                <div class="facility-cards">

                    <div class="facility-card">
                        <h3>4 Lab Komputer</h3>

                        <p>
                            Untuk keperluan kegiatan belajar
                            dan mengajar
                        </p>

                    </div>

                    <div class="facility-card">
                        <h3>1 Gedung SGD</h3>

                        <p>
                            Untuk keperluan kegiatan belajar
                            dan mengajar juga TEFA
                        </p>

                    </div>

                </div>
            </div>

            <!-- Ruang Praktik -->
            <div class="facility-image">

                <img src="<?php echo e(asset('images/posterpplg.jpg')); ?>"
                    alt="Ruang Praktik Siswa">

                <h3>RUANG PRAKTIK SISWA</h3>

            </div>

        </section>

    </main>

</body>
</html><?php /**PATH C:\laragon\www\Repo Naya\asas_naira_xipplg1_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>