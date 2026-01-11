    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h5 class="card-title">Total Penjualan</h5>
                <h2>Rp <?= number_format($monthSummary['total_revenue'] ?? 0, 0, ',', '.') ?></h2>
                <p class="card-text">Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h5 class="card-title">Transaksi</h5>
                <h2><?= number_format($todaySummary['total_transactions'] ?? 0) ?></h2>
                <p class="card-text">Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <h5 class="card-title">Produk Terlaris</h5>
                <h2><?= $topProduct['name'] ?? '-' ?></h2>
                <p class="card-text">Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body">
                <h5 class="card-title">Terjual</h5>
                <h2><?= $topProduct['total_qty'] ?? 0 ?></h2>
                <p class="card-text"><?= $topProduct['name'] ?? '-' ?></p>
            </div>
        </div>
    </div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-area me-1"></i>
                Grafik Penjualan Bulanan
            </div>
            <div class="card-body">
                <canvas id="salesChart" width="100%" height="40"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-crown me-1"></i>
                Top 5 Produk (Global)
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Nasi Goreng
                        <span class="badge bg-primary rounded-pill">120 terjual</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Ayam Bakar
                        <span class="badge bg-primary rounded-pill">90 terjual</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Es Teh Manis
                        <span class="badge bg-primary rounded-pill">200 terjual</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('salesChart').getContext('2d');
    
    // In real app, these should come from $chartData
    var dates = <?= json_encode(array_column($chartData, 'date')) ?>;
    var totals = <?= json_encode(array_column($chartData, 'total')) ?>;

    var myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'Penjualan Harian (Current Month)',
                data: totals,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
