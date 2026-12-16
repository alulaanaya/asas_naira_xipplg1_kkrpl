<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamu-PPLG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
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

        header {
            background-color: #ffffff;
            padding: 12px 30px;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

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

        .nav-menu {
            display: flex;
            list-style: none;
            align-items: center;
            gap: 20px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #222;
            font-size: 14px;
        }

        .nav-menu a.active {
            background-color: #39AAA0;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 20px;
        }

        .container {
            width: 100%;
            max-width: 950px;
            margin: 30px auto;
            padding: 0 10px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 420px;
            margin-bottom: 16px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px;
            border: 1px solid #86d1ca;
            border-radius: 20px;
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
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
            cursor: pointer;
        }

        .btn-reset {
            background-color: #ffffff;
            color: #222;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 12px;
        }

        .guru-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .guru-card {
            background-color: #ffffff;
            min-height: 185px;
            border-radius: 12px;
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .guru-card img {
            width: 82px;
            height: 82px;
            object-fit: cover;
            object-position: top;
            margin-bottom: 8px;
        }

        .guru-card h3 {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.35;
            margin-bottom: 6px;
        }

        .guru-card p {
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35;
        }

        .empty-state {
            grid-column: 1 / -1;
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px 16px;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="{{ asset('images/logopplg.png') }}" alt="Logo PPLG">
                <div>
                    <h3>PPLG</h3>
                    <p>SMKN 4 TASIKMALAYA</p>
                </div>
            </div>

            <ul class="nav-menu">
                <li>
                    <a href="{{ route('tamu.dashboard') }}">Dashboard</a>
                </li>

                <li>
                    <a href="{{ route('tamu.dataguru.index') }}" class="active">Data Guru</a>
                </li>

                <li>
                    <a href="{{ route('tamu.about') }}">About</a>
                </li>
            </ul>

        </nav>
    </header>

    <main class="container">
        <form action="{{ route('tamu.dataguru.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="q"
                value="{{ $search ?? request('q', '') }}"
                placeholder="Cari"
                class="search-input"
            >
            <button type="submit" class="btn-cari">Cari</button>
            @if (!empty($search ?? request('q')))
                <a href="{{ route('tamu.dataguru.index') }}" class="btn-reset">Reset</a>
            @endif
        </form>

        <section class="guru-grid">
            @forelse ($gurus ?? [] as $guru)
                @php
                    $namaGuru = $guru->nama_guru ?? $guru->nama ?? '-';
                    $nipRaw = trim((string) ($guru->nip ?? ''));
                    $nipFormatted = $nipRaw === ''
                        ? '-'
                        : (preg_match('/^nip\.?\s*/i', $nipRaw)
                            ? preg_replace('/^nip\.?\s*/i', 'NIP. ', $nipRaw)
                            : 'NIP. ' . $nipRaw);
                    $namaMapel = $guru->mapel?->nama_mapel ?? '';
                    $fotoGuru = $guru->foto ?: 'images/gurucowok.jpg';
                @endphp

                <div class="guru-card">
                    <img src="{{ asset($fotoGuru) }}" alt="{{ $namaGuru }}">
                    <h3>{{ $namaGuru }}</h3>
                    <h3>{{ $nipFormatted }}</h3>
                    @if (!empty($namaMapel))
                        <p>{{ $namaMapel }}</p>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    Data guru tidak ditemukan.
                </div>
            @endforelse
        </section>
    </main>
</body>
</html>