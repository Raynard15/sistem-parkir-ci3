<h3 class="mb-3">Audit Log Aktivitas Sistem</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada catatan aktivitas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $l): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i:s', strtotime($l->created_at)); ?></td>
                                <td><?= $l->user_name ? html_escape($l->user_name . ' (' . $l->username . ')') : 'Sistem'; ?></td>
                                <td><span class="badge bg-secondary"><?= html_escape($l->action_type); ?></span></td>
                                <td><code><?= html_escape($l->module); ?></code></td>
                                <td><?= html_escape($l->description); ?></td>
                                <td><?= html_escape($l->ip_address); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>