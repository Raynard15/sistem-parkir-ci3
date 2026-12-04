<nav class="col-md-3 col-lg-2 d-md-block bg-white border-end min-vh-100 py-3">
    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('dashboard'); ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
        </li>

        <li class="nav-item mt-2 px-3 text-muted small fw-bold">OPERASIONAL PARKIR</li>
        <?php if ($this->session->userdata('role') === 'petugas'): ?>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('parking/entry'); ?>">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Kendaraan Masuk
                </a>
            </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('parking/active'); ?>">
                <i class="bi bi-car-front me-2"></i>Kendaraan Parkir & Keluar
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark" href="<?= base_url('parking/history'); ?>">
                <i class="bi bi-clock-history me-2"></i>Riwayat Transaksi
            </a>
        </li>

        <?php if ($this->session->userdata('role') === 'admin'): ?>
            <li class="nav-item mt-2 px-3 text-muted small fw-bold">ADMINISTRATOR</li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('vehicle_types'); ?>">
                    <i class="bi bi-tags me-2"></i>Jenis Kendaraan & Tarif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('users'); ?>">
                    <i class="bi bi-people me-2"></i>Kelola Akun Petugas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('reports'); ?>">
                    <i class="bi bi-file-earmark-spreadsheet me-2"></i>Laporan & Export
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('logs/activity'); ?>">
                    <i class="bi bi-journal-text me-2"></i>Audit Log Aktivitas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="<?= base_url('logs/login'); ?>">
                    <i class="bi bi-shield-lock me-2"></i>Audit Log Login
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= html_escape($this->session->flashdata('success')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= html_escape($this->session->flashdata('error')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>