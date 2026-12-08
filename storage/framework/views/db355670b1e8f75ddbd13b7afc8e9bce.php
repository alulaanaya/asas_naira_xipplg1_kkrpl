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

        /* TABLET */
        @media (max-width: 768px) {
            .guru-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* HANDPHONE */
        @media (max-width: 480px) {
            header {
                padding: 12px 15px;
            }

            .navbar {
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-menu {
                gap: 15px;
            }

            .nav-menu a {
                font-size: 12px;
            }

            .guru-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .guru-card {
                min-height: 175px;
            }

            .guru-card img {
                width: 70px;
                height: 70px;
            }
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
                    <a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a>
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

        <section class="guru-grid">

            <!-- GURU 1 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Taufik H, S.Kom">
                <h3>P. Taufik H, S.Kom</h3>
                <p><span class="tebal">Kaprog PPLG</span></p>
            </div>

            <!-- GURU 2 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Zul Hilmi, S.T">
                <h3>P. Zul Hilmi, S.T</h3>
                <p><span class="tebal">Kabeng PPLG</span></p>
            </div>

            <!-- GURU 3 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Andi M. P, S.Kom">
                <h3>P. Andi M. P, S.Kom</h3>
                <p><span class="tebal">Konsentrasi Keahlian</span><br>(Figma, Desain)</p>
            </div>

            <!-- GURU 4 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Adi Iasan, S.T">
                <h3>P. Adi Iasan, S.T</h3>
                <p><span class="tebal">Konsentrasi Keahlian</span><br>(CSS, Frontend)</p>
            </div>

            <!-- GURU 5 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Bintang A. W, S.T">
                <h3>P. Bintang A. W, S.T</h3>
                <p><span class="tebal">Konsentrasi Keahlian</span><br>(Laravel, Backend)</p>
            </div>

            <!-- GURU 6 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucowok.jpg')); ?>" alt="P. Deni M, S.T">
                <h3>P. Deni M, S.T</h3>
                <p><span class="tebal">Konsentrasi Keahlian</span><br>(Database, Backend)</p>
            </div>

            <!-- GURU 7 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucewek.png')); ?>" alt="B. Lisye D.I, S.Kom">
                <h3>B. Lisye D.I, S.Kom</h3>
                <p><span class="tebal">Mapel Pilihan</span><br>(Android)</p>
            </div>

            <!-- GURU 8 -->
            <div class="guru-card">
                <img src="<?php echo e(asset('images/gurucewek.png')); ?>" alt="B. Suminar, S.Kom., M.Kom">
                <h3>B. Suminar, S.Kom., M.Kom</h3>
                <p><span class="tebal">Mapel Pilihan</span><br>(BRD)</p>
            </div>

        </section>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\project-asas_naira_xipplg1_kkrpl-laravel13\resources\views/dataguru.blade.php ENDPATH**/ ?>