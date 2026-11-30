<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="text-center fw-bold mb-1">Sistem Parkir</h4>
                        <p class="text-center text-muted small mb-4">Silakan masuk menggunakan akun Anda</p>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger py-2 small">
                                <?= html_escape($this->session->flashdata('error')); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (validation_errors()): ?>
                            <div class="alert alert-warning py-2 small">
                                <?= validation_errors('<div>', '</div>'); ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open('auth/login'); ?>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control"
                                       value="<?= set_value('username'); ?>" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        <?= form_close(); ?>
                    </div>
                </div>
                <p class="text-center text-muted small mt-3 mb-0">
                    Default: <code>admin</code> / <code>password</code> atau <code>petugas</code> / <code>password</code>
                </p>
            </div>
        </div>
    </div>
</body>
</html>