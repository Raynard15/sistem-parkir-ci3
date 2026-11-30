<h3 class="mb-3">Catat Kendaraan Masuk</h3>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger py-2 small"><?= validation_errors('<div>', '</div>'); ?></div>
                <?php endif; ?>

                <?php if ($remaining <= 0): ?>
                    <div class="alert alert-warning">
                        <strong>Kapasitas Parkir Penuh!</strong> Tidak dapat menerima kendaraan masuk sebelum ada kendaraan yang keluar.
                    </div>
                <?php endif; ?>

                <?= form_open('parking/entry'); ?>
                    <div class="mb-3">
                        <label class="form-label">Nomor Polisi</label>
                        <input type="text" name="plate_number" class="form-control form-control-lg text-uppercase"
                               placeholder="Contoh: B 1234 XYZ"
                               value="<?= set_value('plate_number'); ?>"
                               <?= $remaining <= 0 ? 'disabled' : 'required autofocus'; ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kendaraan</label>
                        <select name="vehicle_type_id" class="form-select" <?= $remaining <= 0 ? 'disabled' : 'required'; ?>>
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            <?php foreach ($vehicle_types as $vt): ?>
                                <option value="<?= $vt->id; ?>" <?= set_select('vehicle_type_id', $vt->id); ?>>
                                    <?= html_escape($vt->name); ?> (Jam 1: Rp<?= number_format($vt->first_hour_rate, 0, ',', '.'); ?> | Berikutnya: Rp<?= number_format($vt->next_hour_rate, 0, ',', '.'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Waktu Masuk (Otomatis Server)</label>
                        <input type="text" class="form-control bg-light" value="<?= date('d-m-Y H:i:s'); ?>" readonly>
                    </div>

                    <button type="submit" class="btn btn-primary" <?= $remaining <= 0 ? 'disabled' : ''; ?>>
                        <i class="bi bi-check-circle me-1"></i>Simpan Kendaraan Masuk
                    </button>
                <?= form_close(); ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Status Slot Parkir Saat Ini</h6>
                <h2 class="fw-bold my-2"><?= $active_count; ?> / <?= $max_capacity; ?> <small class="fs-6 fw-normal text-muted">Terisi</small></h2>
                <p class="mb-0">Sisa kapasitas tersedia: <span class="badge bg-<?= $remaining > 0 ? 'success' : 'danger'; ?>"><?= $remaining; ?> Slot</span></p>
            </div>
        </div>
    </div>
</div>