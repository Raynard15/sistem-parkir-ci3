<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Laporan Transaksi & Pendapatan</h3>
    <a href="<?= base_url('reports/export_csv?' . $_SERVER['QUERY_STRING']); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-file-earmark-excel me-1"></i>Export CSV / Excel
    </a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="get" action="<?= base_url('reports'); ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Jenis Laporan</label>
                <select name="period_type" id="period_type" class="form-select form-select-sm" onchange="togglePeriodInputs()">
                    <option value="daily" <?= $period_type === 'daily' ? 'selected' : ''; ?>>Harian</option>
                    <option value="monthly" <?= $period_type === 'monthly' ? 'selected' : ''; ?>>Bulanan</option>
                    <option value="range" <?= $period_type === 'range' ? 'selected' : ''; ?>>Rentang Tanggal</option>
                </select>
            </div>

            <div class="col-md-3 period-group" id="group_daily">
                <label class="form-label small mb-1">Pilih Tanggal</label>
                <input type="date" name="date_val" class="form-control form-control-sm" value="<?= html_escape($date_val); ?>">
            </div>

            <div class="col-md-3 period-group d-none" id="group_monthly">
                <label class="form-label small mb-1">Pilih Bulan</label>
                <input type="month" name="month_val" class="form-control form-control-sm" value="<?= html_escape($month_val); ?>">
            </div>

            <div class="col-md-2 period-group d-none" id="group_range_from">
                <label class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="<?= html_escape($date_from); ?>">
            </div>
            <div class="col-md-2 period-group d-none" id="group_range_to">
                <label class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="<?= html_escape($date_to); ?>">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pendapatan Periode Terpilih</div>
                <h3 class="fw-bold text-success my-1">Rp <?= number_format($total_revenue, 0, ',', '.'); ?></h3>
                <small class="text-muted">Dari <?= count($transactions); ?> transaksi selesai</small>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold small">Rekap Berdasarkan Jenis Kendaraan</div>
            <div class="card-body py-2">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Jenis Kendaraan</th>
                            <th>Jumlah Transaksi</th>
                            <th class="text-end">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recap_types)): ?>
                            <tr><td colspan="3" class="text-center text-muted small">Belum ada data.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recap_types as $type_name => $info): ?>
                                <tr>
                                    <td><?= html_escape($type_name); ?></td>
                                    <td><?= $info['count']; ?> kendaraan</td>
                                    <td class="text-end fw-semibold">Rp <?= number_format($info['revenue'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Tiket</th>
                        <th>No. Polisi</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi</th>
                        <th class="text-end">Total Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="8" class="text-center text-muted">Tidak ada transaksi selesai pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($transactions as $t): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><code><?= html_escape($t->ticket_code); ?></code></td>
                                <td class="fw-bold"><?= html_escape($t->plate_number); ?></td>
                                <td><?= html_escape($t->vehicle_type_name); ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($t->entry_time)); ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($t->exit_time)); ?></td>
                                <td><?= $t->duration_hours; ?> Jam</td>
                                <td class="text-end fw-semibold">Rp <?= number_format($t->total_fee, 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function togglePeriodInputs() {
        const val = document.getElementById('period_type').value;
        document.querySelectorAll('.period-group').forEach(el => el.classList.add('d-none'));

        if (val === 'daily') {
            document.getElementById('group_daily').classList.remove('d-none');
        } else if (val === 'monthly') {
            document.getElementById('group_monthly').classList.remove('d-none');
        } else {
            document.getElementById('group_range_from').classList.remove('d-none');
            document.getElementById('group_range_to').classList.remove('d-none');
        }
    }
    togglePeriodInputs();
</script>