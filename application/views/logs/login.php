<h3 class="mb-3">Audit Log Login & Logout</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Waktu</th>
                        <th>Username</th>
                        <th>Nama Pengguna</th>
                        <th>Event</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada riwayat login.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $l): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i:s', strtotime($l->created_at)); ?></td>
                                <td><code><?= html_escape($l->username_attempt); ?></code></td>
                                <td><?= $l->user_name ? html_escape($l->user_name) : '-'; ?></td>
                                <td>
                                    <?php if ($l->event_type === 'login_success'): ?>
                                        <span class="badge bg-success">Login Berhasil</span>
                                    <?php elseif ($l->event_type === 'login_failed'): ?>
                                        <span class="badge bg-danger">Login Gagal</span>
                                    <?php else: ?>
                                        <span class="badge bg-info text-dark">Logout</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= html_escape($l->ip_address); ?></td>
                                <td class="text-truncate" style="max-width: 240px;"><?= html_escape($l->user_agent); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>