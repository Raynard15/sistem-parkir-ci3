<h3 class="mb-3">Proses Kendaraan Keluar & Pembayaran</h3>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Detail Transaksi Parkir</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="40%">Kode Tiket</th>
                        <td>: <code><?= html_escape($trx->ticket_code); ?></code></td>
                    </tr>
                    <tr>
                        <th>Nomor Polisi</th>
                        <td class="fw-bold fs-5">: <?= html_escape($trx->plate_number); ?></td>
                    </tr>
                    <tr>
                        <th>Jenis Kendaraan</th>
                        <td>: <?= html_escape($trx->vehicle_type_name); ?></td>
                    </tr>
                    <tr>
                        <th>Waktu Masuk</th>
                        <td>: <?= date('d/m/Y H:i:s', strtotime($trx->entry_time)); ?></td>
                    </tr>
                    <tr>
                        <th>Waktu Keluar</th>
                        <td>: <?= date('d/m/Y H:i:s', strtotime($calc['exit_time'])); ?></td>
                    </tr>
                    <tr>
                        <th>Durasi Parkir</th>
                        <td>: <span class="badge bg-info text-dark"><?= $calc['duration_hours']; ?> Jam</span> (dibulatkan ke atas, min. 1 jam)</td>
                    </tr>
                    <tr>
                        <th>Tarif Berlaku (Snapshot)</th>
                        <td>: Jam 1 Rp<?= number_format($trx->snapshot_first_hour_rate, 0, ',', '.'); ?> | Berikutnya Rp<?= number_format($trx->snapshot_next_hour_rate, 0, ',', '.'); ?></td>
                    </tr>
                    <tr class="border-top">
                        <th class="pt-3 fs-5">Total Biaya</th>
                        <td class="pt-3 fs-4 fw-bold text-primary">: Rp <?= number_format($calc['total_fee'], 0, ',', '.'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Input Pembayaran</div>
            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger py-2 small"><?= validation_errors('<div>', '</div>'); ?></div>
                <?php endif; ?>

                <?= form_open('parking/checkout/' . $trx->id); ?>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash">Tunai (Cash)</option>
                            <option value="qris">QRIS</option>
                            <option value="debit">Kartu Debit</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nominal Uang Dibayarkan (Rp)</label>
                        <input type="number" name="amount_paid" id="amount_paid" class="form-control form-control-lg"
                               min="<?= (int) $calc['total_fee']; ?>" value="<?= (int) $calc['total_fee']; ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Estimasi Kembalian</label>
                        <input type="text" id="change_display" class="form-control bg-light fw-bold text-success" value="Rp 0" readonly>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check2-circle me-1"></i>Selesaikan & Cetak Bukti
                        </button>
                        <a href="<?= base_url('parking/active'); ?>" class="btn btn-secondary">Batal</a>
                    </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
    const totalFee = <?= (float) $calc['total_fee']; ?>;
    const paidInput = document.getElementById('amount_paid');
    const changeDisplay = document.getElementById('change_display');

    paidInput.addEventListener('input', function () {
        const paid = parseFloat(this.value) || 0;
        const diff = paid - totalFee;
        if (diff >= 0) {
            changeDisplay.value = 'Rp ' + diff.toLocaleString('id-ID');
            changeDisplay.classList.remove('text-danger');
            changeDisplay.classList.add('text-success');
        } else {
            changeDisplay.value = 'Kurang Rp ' + Math.abs(diff).toLocaleString('id-ID');
            changeDisplay.classList.remove('text-success');
            changeDisplay.classList.add('text-danger');
        }
    });
</script>