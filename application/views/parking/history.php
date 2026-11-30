<h3 class="mb-3">Riwayat Transaksi Parkir</h3>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="get" action="<?= base_url('parking/history'); ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Nomor Polisi</label>
                <input type="text" name="plate" class="form-control form-control-sm"
                       placeholder="Cari plat..." value="<?= html_escape($filters['plate']); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Jenis Kendaraan</label>
                <select name="vehicle_type_id" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($vehicle_types as $vt): ?>
                        <option value="<?= $vt->id; ?>" <?= ($filters['vehicle_type_id'] == $vt->id) ? 'selected' : ''; ?>>
                            <?= html_escape($vt->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= html_escape($filters['date_from']); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= html_escape($filters['date_to']); ?>">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                <a href="<?= base_url('parking/history'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>No. Polisi</th>
                        <th>Jenis</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Struk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="9" class="text-center text-muted">Data transaksi tidak ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><code><?= html_escape($t->ticket_code); ?></code></td>
                                <td class="fw-bold"><?= html_escape($t->plate_number); ?></td>
                                <td><?= html_escape($t->vehicle_type_name); ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($t->entry_time)); ?></td>
                                <td><?= $t->exit_time ? date('d/m/Y H:i', strtotime($t->exit_time)) : '-'; ?></td>
                                <td><?= $t->duration_hours ? $t->duration_hours . ' Jam' : '-'; ?></td>
                                <td><?= $t->total_fee !== NULL ? 'Rp ' . number_format($t->total_fee, 0, ',', '.') : '-'; ?></td>
                                <td>
                                    <?php if ($t->status === 'active'): ?>
                                        <span class="badge bg-warning text-dark">Parkir</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t->status === 'completed'): ?>
                                        <a href="<?= base_url('parking/receipt/' . $t->id); ?>" class="btn btn-outline-primary btn-sm py-0 px-2">Struk</a>
                                    <?php else: ?>
                                        <a href="<?= base_url('parking/checkout/' . $t->id); ?>" class="btn btn-outline-success btn-sm py-0 px-2">Proses</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>