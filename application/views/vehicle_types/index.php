<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Jenis Kendaraan & Tarif</h3>
    <a href="<?= base_url('vehicle_types/create'); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Jenis Kendaraan
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif Jam Pertama</th>
                        <th>Tarif Jam Berikutnya</th>
                        <th>Status</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($types as $t): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-semibold"><?= html_escape($t->name); ?></td>
                            <td>Rp <?= number_format($t->first_hour_rate, 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format($t->next_hour_rate, 0, ',', '.'); ?></td>
                            <td>
                                <?php if ((int) $t->is_active === 1): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('vehicle_types/edit/' . $t->id); ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>