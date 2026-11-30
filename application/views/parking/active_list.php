<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Kendaraan Sedang Parkir</h3>
        <small class="text-muted">Terisi <?= $active_count; ?> dari <?= $max_capacity; ?> slot</small>
    </div>
    <a href="<?= base_url('parking/entry'); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Kendaraan Masuk
    </a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form method="get" action="<?= base_url('parking/active'); ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari Nomor Polisi atau Kode Tiket..." value="<?= html_escape($keyword); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-dark btn-sm">Cari</button>
                <?php if (!empty($keyword)): ?>
                    <a href="<?= base_url('parking/active'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Tarif Snapshot</th>
                        <th>Petugas Masuk</th>
                        <th width="16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Tidak ada kendaraan yang sedang parkir.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><code><?= html_escape($t->ticket_code); ?></code></td>
                                <td class="fw-bold"><?= html_escape($t->plate_number); ?></td>
                                <td><?= html_escape($t->vehicle_type_name); ?></td>
                                <td><?= date('d/m/Y H:i:s', strtotime($t->entry_time)); ?></td>
                                <td class="small">
                                    Jam 1: Rp<?= number_format($t->snapshot_first_hour_rate, 0, ',', '.'); ?><br>
                                    Next: Rp<?= number_format($t->snapshot_next_hour_rate, 0, ',', '.'); ?>
                                </td>
                                <td><?= html_escape($t->entry_officer); ?></td>
                                <td>
                                    <a href="<?= base_url('parking/checkout/' . $t->id); ?>" class="btn btn-success btn-sm">
                                        <i class="bi bi-cash-coin me-1"></i>Keluar & Bayar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>