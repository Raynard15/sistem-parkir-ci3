<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
    <h3 class="mb-0">Bukti Pembayaran Parkir</h3>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak Struk
        </button>
        <a href="<?= base_url('parking/active'); ?>" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 450px;">
    <div class="card-body p-4">
        <div class="text-center border-bottom pb-3 mb-3">
            <h5 class="fw-bold mb-0">STRUK PEMBAYARAN PARKIR</h5>
            <small class="text-muted">SIM Parkir Kendaraan</small>
        </div>

        <table class="table table-sm table-borderless small mb-3">
            <tr>
                <td>Kode Tiket</td>
                <td class="text-end fw-semibold"><?= html_escape($trx->ticket_code); ?></td>
            </tr>
            <tr>
                <td>Nomor Polisi</td>
                <td class="text-end fw-bold fs-6"><?= html_escape($trx->plate_number); ?></td>
            </tr>
            <tr>
                <td>Jenis Kendaraan</td>
                <td class="text-end"><?= html_escape($trx->vehicle_type_name); ?></td>
            </tr>
            <tr>
                <td>Waktu Masuk</td>
                <td class="text-end"><?= date('d/m/Y H:i:s', strtotime($trx->entry_time)); ?></td>
            </tr>
            <tr>
                <td>Waktu Keluar</td>
                <td class="text-end"><?= date('d/m/Y H:i:s', strtotime($trx->exit_time)); ?></td>
            </tr>
            <tr>
                <td>Durasi</td>
                <td class="text-end"><?= (int) $trx->duration_hours; ?> Jam</td>
            </tr>
            <tr>
                <td>Metode Bayar</td>
                <td class="text-end text-uppercase"><?= html_escape($trx->payment_method); ?></td>
            </tr>
            <tr class="border-top">
                <td class="pt-2 fw-bold">Total Biaya</td>
                <td class="pt-2 text-end fw-bold">Rp <?= number_format($trx->total_fee, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Dibayar</td>
                <td class="text-end">Rp <?= number_format($trx->amount_paid, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="text-end fw-semibold">Rp <?= number_format($trx->change_amount, 0, ',', '.'); ?></td>
            </tr>
        </table>

        <div class="text-center border-top pt-3 small text-muted">
            Petugas: <?= html_escape($trx->exit_officer); ?><br>
            Terima kasih atas kunjungan Anda.
        </div>
    </div>
</div>