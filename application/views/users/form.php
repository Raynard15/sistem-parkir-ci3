<h3 class="mb-3"><?= html_escape($title); ?></h3>

<div class="card shadow-sm border-0" style="max-width: 600px;">
    <div class="card-body">
        <?php if (validation_errors()): ?>
            <div class="alert alert-danger py-2 small"><?= validation_errors('<div>', '</div>'); ?></div>
        <?php endif; ?>

        <?= form_open($user ? 'users/edit/' . $user->id : 'users/create'); ?>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       value="<?= set_value('name', $user ? $user->name : ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= set_value('username', $user ? $user->username : ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <?= $user ? '<small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small>' : ''; ?></label>
                <input type="password" name="password" class="form-control" <?= $user ? '' : 'required'; ?>>
            </div>
            <div class="form-check form-switch mb-4">
                <?php $checked = $user ? ((int)$user->is_active === 1) : TRUE; ?>
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= $checked ? 'checked' : ''; ?>>
                <label class="form-check-label" for="is_active">Akun Aktif</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('users'); ?>" class="btn btn-secondary">Batal</a>
            </div>
        <?= form_close(); ?>
    </div>
</div>