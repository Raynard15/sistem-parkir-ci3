<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kelola Akun Petugas</h3>
    <a href="<?= base_url('users/create'); ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Tambah Petugas
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Dibuat Pada</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data petugas.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($users as $u): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= html_escape($u->name); ?></td>
                                <td><code><?= html_escape($u->username); ?></code></td>
                                <td>
                                    <?php if ((int) $u->is_active === 1): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= html_escape($u->created_at); ?></td>
                                <td>
                                    <a href="<?= base_url('users/edit/' . $u->id); ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="<?= base_url('users/delete/' . $u->id); ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus akun petugas ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>  