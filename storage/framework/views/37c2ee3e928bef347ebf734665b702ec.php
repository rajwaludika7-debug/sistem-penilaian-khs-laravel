<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penilaian & KHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #111827 0%, #1f2937 60%, #7f1d1d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .login-card {
            max-width: 430px;
            width: 100%;
            border: none;
            border-radius: 14px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }
        .login-header {
            background-color: #111827;
            color: #facc15;
            padding: 24px;
            text-align: center;
            border-bottom: 3px solid #eab308;
        }
        .btn-login {
            background-color: #111827;
            color: #facc15;
            font-weight: 600;
            border: 1px solid #facc15;
        }
        .btn-login:hover {
            background-color: #facc15;
            color: #111827;
        }
    </style>
</head>
<body>
    <div class="card login-card bg-white">
        <div class="login-header">
            <h4 class="mb-1 fw-bold">SISTEM PENILAIAN & KHS</h4>
            <small class="text-light opacity-75">Pemrograman Web 2 • Universitas Pamulang</small>
        </div>
        <div class="card-body p-4">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 small">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.post')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="contoh: admin@siakad.com"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn btn-login w-100 py-2">Masuk ke Sistem</button>
            </form>

            <hr class="my-4">
            <div class="small text-muted">
                <div class="fw-semibold text-dark mb-1">Akun Uji Coba (Seeder):</div>
                <div><strong>Admin:</strong> admin@siakad.com / password123</div>
                <div><strong>Dosen:</strong> dosen@siakad.com / password123</div>
                <div><strong>Mahasiswa:</strong> mahasiswa@siakad.com / password123</div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\sistem-khs\resources\views/auth/login.blade.php ENDPATH**/ ?>