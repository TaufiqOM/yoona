<div class="container-fluid p-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #1f2937;"><i class="fas fa-chart-bar me-2" style="color: #667eea;"></i>Laporan Penjualan</h4>
            <p class="text-muted mb-0 small">Monitoring performa penjualan dan statistik</p>
        </div>
    </div>

    <!-- Filter Card - Compact -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-semibold mb-1" style="color: #6b7280;">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control form-control-sm rounded-3" value="<?= $filters['start_date'] ?>" style="border: 2px solid #e5e7eb;">
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-semibold mb-1" style="color: #6b7280;">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control form-control-sm rounded-3" value="<?= $filters['end_date'] ?>" style="border: 2px solid #e5e7eb;">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold mb-1" style="color: #6b7280;">Cabang</label>
                        <select name="branch_id" class="form-select form-select-sm rounded-3" style="border: 2px solid #e5e7eb;">
                            <option value="">Semua Cabang</option>
                            <?php foreach ($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= $filters['branch_id'] == $branch['id'] ? 'selected' : '' ?>>
                                <?= $branch['name'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold mb-1" style="color: #6b7280;">Kasir</label>
                        <select name="user_id" class="form-select form-select-sm rounded-3" style="border: 2px solid #e5e7eb;">
                            <option value="">Semua Kasir</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>" <?= $filters['user_id'] == $user['id'] ? 'selected' : '' ?>>
                                <?= $user['name'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <button type="submit" class="btn btn-sm w-100 py-2 fw-semibold rounded-3 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Stats - Compact Grid -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6 col-md-6">
            <div class="card border-0 rounded-4 overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-3 p-2 me-3">
                            <i class="fas fa-money-bill-wave fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <p class="mb-0 small opacity-75">Total Pendapatan</p>
                            <h4 class="mb-0 fw-bold">Rp <?= number_format($summary['total_revenue'] ?? 0, 0, ',', '.') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6">
            <div class="card border-0 rounded-4 overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-3 p-2 me-3">
                            <i class="fas fa-shopping-cart fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <p class="mb-0 small opacity-75">Total Transaksi</p>
                            <h4 class="mb-0 fw-bold"><?= number_format($summary['total_transactions'] ?? 0) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="mb-0 fw-bold" style="color: #1f2937;"><i class="fas fa-chart-line me-2" style="color: #667eea;"></i>Grafik Penjualan Harian</h6>
        </div>
        <div class="card-body p-3">
            <canvas id="salesChart" height="60"></canvas>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="row g-3 mb-4">
        <!-- Top Products -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold" style="color: #1f2937;"><i class="fas fa-crown me-2" style="color: #f59e0b;"></i>Produk Terfavorit</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 ps-3">Produk</th>
                                    <th class="border-0 py-2 text-end pe-3">Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($topProducts)): ?>
                                    <?php foreach ($topProducts as $index => $p): ?>
                                    <tr>
                                        <td class="py-2 ps-3">
                                            <span class="badge bg-light text-dark me-2"><?= $index + 1 ?></span>
                                            <?= $p['name'] ?>
                                        </td>
                                        <td class="text-end pe-3 fw-semibold" style="color: #667eea;"><?= $p['total_qty'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="2" class="text-center text-muted py-4">Tidak ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branch Best Products (if all branches selected) -->
        <?php if (empty($filters['branch_id'])): ?>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold" style="color: #1f2937;"><i class="fas fa-store me-2" style="color: #10b981;"></i>Produk Favorit per Cabang</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 py-2 ps-3">Cabang</th>
                                    <th class="border-0 py-2">Produk Top</th>
                                    <th class="border-0 py-2 text-end pe-3">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($branchBestProducts)): ?>
                                    <?php foreach ($branchBestProducts as $b): ?>
                                    <tr>
                                        <td class="py-2 ps-3 fw-semibold"><?= $b['branch_name'] ?></td>
                                        <td class="py-2"><?= $b['product_name'] ?></td>
                                        <td class="text-end pe-3 fw-semibold" style="color: #10b981;"><?= $b['qty'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Detailed Sales -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="mb-0 fw-bold" style="color: #1f2937;"><i class="fas fa-table me-2" style="color: #3b82f6;"></i>Detail Penjualan</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-2 ps-3">ID</th>
                            <th class="border-0 py-2">Tanggal</th>
                            <th class="border-0 py-2">Cabang</th>
                            <th class="border-0 py-2">Kasir</th>
                            <th class="border-0 py-2 text-end pe-3">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salesList as $sale): ?>
                        <tr>
                            <td class="py-2 ps-3"><span class="badge bg-light text-dark">#<?= $sale['id'] ?></span></td>
                            <td class="py-2 small"><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
                            <td class="py-2"><?= $sale['branch_name'] ?></td>
                            <td class="py-2"><?= $sale['cashier_name'] ?></td>
                            <td class="text-end pe-3 fw-semibold" style="color: #10b981;">Rp <?= number_format($sale['total_amount'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('salesChart').getContext('2d');
    
    var dates = <?= json_encode(array_column($dailySales, 'date')) ?>;
    var totals = <?= json_encode(array_column($dailySales, 'total')) ?>;

    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: dates,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: totals,
                backgroundColor: 'rgba(102, 126, 234, 0.8)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [5, 5]
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
