<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? html_escape($title) . ' - ' : ''; ?>Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3 sticky-top">
    <a class="navbar-brand fw-bold" href="<?= base_url('dashboard'); ?>">
        <i class="bi bi-p-square-fill me-1"></i> SIM Parkir
    </a>
    <div class="d-flex align-items-center text-white gap-3">
        <span class="small">
            <?= html_escape($this->session->userdata('name')); ?>
            <span class="badge bg-primary text-uppercase ms-1"><?= html_escape($this->session->userdata('role')); ?></span>
        </span>
        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-outline-light btn-sm"
           onclick="return confirm('Yakin ingin keluar?');">Logout</a>
    </div>
</nav>
<div class="container-fluid">
    <div class="row">