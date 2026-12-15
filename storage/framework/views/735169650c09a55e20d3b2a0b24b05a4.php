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

        /* AREA UTAMA */
        .container {
            width: 100%;
            max-width: 950px;
            margin: 28px auto;
            padding: 0 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* BAGIAN ATAS (FOTO + BIO) */
        .about-top {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 16px;
            align-items: stretch;
        }

        .photo-card {
            border-radius: 10px;
            overflow: hidden;
        }

        .photo-card img {
            width: 100%;
            height: 290px;
            object-fit: cover;
            object-position: top;
            border-radius: 10px;
        }

        .bio-card {
            background-color: #39AAA0;
            color: #FFFFFF;
            border-radius: 14px;
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .bio-card h1 {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .bio-card h1 span {
            background-color: #ffffff;
            color: #39AAA0;
            padding: 0 6px;
            border-radius: 4px;
        }

        .bio-card p {
            font-size: 15px;
            line-height: 1.65;
            font-weight: 400;
            color: #F4FDFC;
        }

        /* BAGIAN BAWAH (ALASAN MASUK JURUSAN) */
        .reason-card {
            background-color: #39AAA0;
            color: #FFFFFF;
            border-radius: 14px;
            padding: 18px 26px;
        }

        .reason-card h2 {
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .reason-card p {
            font-size: 14px;
            line-height: 1.6;
            color: #F4FDFC;
        }

        .ig-link {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .ig-link img {
            width: 18px;
            height: 18px;
            object-fit: contain;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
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
                    <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.dataguru.index')); ?>">Data Guru</a>
                </li>

                <li>
                    <a href="<?php echo e(route('admin.about')); ?>" class="active">About</a>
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

    <!-- KONTEN UTAMA -->
    <main class="container">
        <section class="about-top">
            <div class="photo-card">
                <img src="<?php echo e(asset('images/naya.jpg')); ?>" alt="Naira Nur Aulia">
            </div>

            <div class="bio-card">
                <div>
                    <h1>HAI!<br>SAYA <span>NAIRA NUR AULIA</span></h1>
                    <p>Saya salah satu siswi di SMKN 4 Tasikmalaya dengan jurusan PPLG.
                        Saya senang menggunakan Figma karena saya bisa membuat desain dengan
                        kemampuan ataupun kemauan diri saya. Saya juga suka mengeskplor atau
                        mempelajari hal baru yang terlihat menyenangkan.</p>
                </div>
                <div class="ig-link">
                    <img src="<?php echo e(asset('images/instagram.jpg')); ?>" alt="Instagram">
                    <p>@alulaanaya</p>
                </div>
            </div>
        </section>

        <section class="reason-card">
            <h2>APA ALASAN SAYA MASUK KE JURUSAN PPLG?</h2>
            <p>Saya memiliki ketertarikan pada bidang teknologi, terlebih lagi seperti ada pengembangan website dan desain UI/UX.</p>
        </section>
    </main>

</body>
</html><?php /**PATH C:\laragon\www\Repo Naya\asas_naira_xipplg1_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>