<h3 class="mb-3"><?= html_escape($title); ?></h3>

<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-body">
        <?php if (validation_errors()): ?>
            <div class="alert alert-danger py-2 small"><?= validation_errors('<div>', '</div>'); ?></div>
        <?php endif; ?>

        <?= form_open($item ? 'vehicle_types/edit/' . $item->id : 'vehicle_types/create'); ?>
            <div class="mb-3">
                <label class="form-label">Nama Jenis Kendaraan</label>
                <input type="text" name="name" class="form-control"
                       value="<?= set_value('name', $item ? $item->name : ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tarif Jam Pertama (Rp)</label>
                <input type="number" name="first_hour_rate" class="form-control" min="0" step="500"
                       value="<?= set_value('first_hour_rate', $item ? (int)$item->first_hour_rate : ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tarif Setiap Jam Berikutnya (Rp)</label>
                <input type="number" name="next_hour_rate" class="form-control" min="0" step="500"
                       value="<?= set_value('next_hour_rate', $item ? (int)$item->next_hour_rate : ''); ?>" required>
            </div>
            <div class="form-check form-switch mb-4">
                <?php $checked = $item ? ((int)$item->is_active === 1) : TRUE; ?>
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= $checked ? 'checked' : ''; ?>>
                <label class="form-check-label" for="is_active">Status Aktif (muncul di form kendaraan masuk)</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('vehicle_types'); ?>" class="btn btn-secondary">Batal</a>
            </div>
        <?= form_close(); ?>
    </div>
</div>