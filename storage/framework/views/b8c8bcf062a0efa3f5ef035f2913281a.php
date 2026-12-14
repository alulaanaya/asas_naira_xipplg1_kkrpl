<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="bg-light">
    <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded position-absolute top-50 start-50 translate-middle" style="width: 25rem;">
        <div class="card-body">
            <h5 class="card-title text-center mb-3">LOGIN</h5>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2" role="alert">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo e(route('proses_login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input name="email" type="email" value="<?php echo e(old('email')); ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" id="exampleInputPassword1" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\project-asas_naira_xipplg1_kkrpl-laravel13\resources\views/login.blade.php ENDPATH**/ ?>