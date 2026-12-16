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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #B8E9E5;
            color: #222222;
            padding: 32px 16px;
        }

        .card-form {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 14px;
            padding: 24px;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background-color: #ffffff;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #39AAA0;
        }

        .preview-foto {
            width: 82px;
            height: 82px;
            object-fit: cover;
            object-position: top;
            border-radius: 8px;
            margin-bottom: 8px;
            display: block;
            border: 1px solid #e2e8f0;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 12px;
        }

        .alert-error ul {
            padding-left: 18px;
        }

        .btn-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-simpan {
            background-color: #39AAA0;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-batal {
            background-color: #e2e8f0;
            color: #1e293b;
            text-decoration: none;
            border-radius: 20px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="card-form">
        <h2>Tambah Data Guru</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $fotoTerpilih = old('foto', 'images/gurucowok.jpg');
            $selectedMapelId = old('id_mapel', '');
        @endphp

        <form action="{{ route('admin.dataguru.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="foto">Foto / Gender</label>
                <img id="previewFoto" src="{{ asset($fotoTerpilih) }}" alt="Preview Foto Guru" class="preview-foto">
                <select id="foto" name="foto">
                    <option value="images/gurucowok.jpg" {{ $fotoTerpilih === 'images/gurucowok.jpg' ? 'selected' : '' }}>
                        Laki-laki (Foto Cowok)
                    </option>
                    <option value="images/gurucewek.png" {{ $fotoTerpilih === 'images/gurucewek.png' ? 'selected' : '' }}>
                        Perempuan (Foto Cewek)
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="nama_guru">Nama Guru</label>
                <input type="text" id="nama_guru" name="nama_guru" value="{{ old('nama_guru', old('nama', '')) }}" required>
            </div>

            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" name="nip" value="{{ old('nip', '') }}" required>
            </div>

            <div class="form-group">
                <label for="id_mapel">Mapel (Opsional)</label>
                <select id="id_mapel" name="id_mapel">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapels ?? [] as $mapel)
                        @php
                            $mId = is_array($mapel) ? ($mapel['id_mapel'] ?? '') : ($mapel->id_mapel ?? '');
                            $mNama = is_array($mapel) ? ($mapel['nama_mapel'] ?? '') : ($mapel->nama_mapel ?? '');
                        @endphp
                        <option value="{{ $mId }}" {{ (string) $selectedMapelId === (string) $mId ? 'selected' : '' }}>
                            {{ $mNama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-simpan">Simpan Guru</button>
                <a href="{{ route('admin.dataguru.index') }}" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>

    <script>
        const selectFoto = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');
        const baseUrl = "{{ asset('') }}";

        selectFoto.addEventListener('change', function () {
            previewFoto.src = baseUrl + this.value.replace(/^\/+/, '');
        });
    </script>

</body>
</html>