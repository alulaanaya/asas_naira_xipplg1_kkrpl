<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Guru - PPLG</title>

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

        <?php if($errors->any()): ?>
            <div class="alert-error">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.dataguru.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="nama">Nama Guru</label>
                <input type="text" id="nama" name="nama" value="<?php echo e(old('nama')); ?>" required>
            </div>

            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" name="nip" value="<?php echo e(old('nip')); ?>" required>
            </div>

            <div class="form-group">
                <label for="jabatan">Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" value="<?php echo e(old('jabatan')); ?>" required>
            </div>

            <div class="form-group">
                <label for="mapel">Mapel (Opsional)</label>
                <input type="text" id="mapel" name="mapel" value="<?php echo e(old('mapel')); ?>">
            </div>

            <div class="form-group">
                <label for="gender">Foto / Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">-- Pilih --</option>
                    <option value="cowok" <?php echo e(old('gender') === 'cowok' ? 'selected' : ''); ?>>Laki-laki (gurucowok.jpg)</option>
                    <option value="cewek" <?php echo e(old('gender') === 'cewek' ? 'selected' : ''); ?>>Perempuan (gurucewek.png)</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-simpan">Simpan Guru</button>
                <a href="<?php echo e(route('dataguru.index')); ?>" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\Repo Naya\asas_naira_xipplg1_kkrpl\resources\views/tambahguru.blade.php ENDPATH**/ ?>