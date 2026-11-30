<h3 class="mb-3">Dashboard Sistem Parkir</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-primary border-4">
            <div class="card-body">
                <div class="text-muted small">Kendaraan Aktif / Kapasitas</div>
                <h4 class="fw-bold mb-0"><?= $active_count; ?> / <?= $max_capacity; ?></h4>
                <small class="text-<?= $remaining > 0 ? 'success' : 'danger'; ?>">
                    Sisa slot: <?= $remaining; ?> kendaraan
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-info border-4">
            <div class="card-body">
                <div class="text-muted small">Kendaraan Masuk Hari Ini</div>
                <h4 class="fw-bold mb-0"><?= $entry_today; ?></h4>
                <small class="text-muted"><?= date('d M Y'); ?></small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-warning border-4">
            <div class="card-body">
                <div class="text-muted small">Kendaraan Keluar Hari Ini</div>
                <h4 class="fw-bold mb-0"><?= $exit_today; ?></h4>
                <small class="text-muted">Transaksi selesai</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 border-start border-success border-4">
            <div class="card-body">
                <div class="text-muted small">Pendapatan Hari Ini</div>
                <h4 class="fw-bold text-success mb-0">Rp <?= number_format($revenue_today, 0, ',', '.'); ?></h4>
                <small class="text-muted">Total pembayaran masuk</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold">Grafik Pendapatan Parkir</span>
        <form method="get" action="<?= base_url('dashboard'); ?>" class="d-flex align-items-center gap-2">
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= html_escape($start_date); ?>">
            <span class="small text-muted">s/d</span>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= html_escape($end_date); ?>">
            <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
        </form>
    </div>
    <div class="card-body">
        <canvas id="revenueChart" height="95"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $chart_labels; ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= $chart_values; ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.75)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>