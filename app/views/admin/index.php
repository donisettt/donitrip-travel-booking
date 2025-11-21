<?php
require_once __DIR__ . '/../../helpers/Formatter.php';
?>

<!-- Welcome Header -->
<div class="dashboard-welcome mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2 class="welcome-title">Selamat Datang kembali, <span class="text-gradient"><?= htmlspecialchars($_SESSION['user_name']); ?></span> 👋</h2>
            <p class="welcome-subtitle">Berikut adalah ringkasan aktivitas DoniTrip hari ini</p>
        </div>
        <div class="welcome-date">
            <div class="date-day"><?= date('l, d F Y') ?></div>
            <div class="date-time"><?= date('H:i') ?> WIB</div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Total Pendapatan -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-card-revenue">
            <div class="stat-card-inner">
                <div class="stat-card-header">
                    <div class="stat-card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-card-trend">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-card-label">Total Pendapatan</div>
                    <div class="stat-card-value"><?= Formatter::currency($data['stats']['total_revenue']); ?></div>
                    <div class="stat-card-footer">
                        <span class="stat-card-change positive">
                            <i class="fas fa-calendar-alt"></i>
                            Bulan ini: <?= Formatter::currency($data['stats']['monthly_revenue']); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-card-transactions">
            <div class="stat-card-inner">
                <div class="stat-card-header">
                    <div class="stat-card-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-card-trend">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-card-label">Total Transaksi</div>
                    <div class="stat-card-value"><?= number_format($data['stats']['total_transactions']); ?></div>
                    <div class="stat-card-footer">
                        <span class="stat-card-change">
                            <i class="fas fa-check-circle"></i>
                            <?= $data['stats']['paid_transactions']; ?> berhasil
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Pending -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-card-pending">
            <div class="stat-card-inner">
                <div class="stat-card-header">
                    <div class="stat-card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-card-trend">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-card-label">Menunggu Pembayaran</div>
                    <div class="stat-card-value"><?= number_format($data['stats']['pending_transactions']); ?></div>
                    <div class="stat-card-footer">
                        <span class="stat-card-change warning">
                            <i class="fas fa-hourglass-half"></i>
                            Perlu tindakan
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Paket Wisata -->
    <div class="col-md-6 col-xl-3">
        <div class="stat-card stat-card-tours">
            <div class="stat-card-inner">
                <div class="stat-card-header">
                    <div class="stat-card-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="stat-card-trend">
                        <i class="fas fa-globe"></i>
                    </div>
                </div>
                <div class="stat-card-body">
                    <div class="stat-card-label">Paket Wisata</div>
                    <div class="stat-card-value"><?= number_format($data['stats']['total_tours']); ?></div>
                    <div class="stat-card-footer">
                        <span class="stat-card-change">
                            <i class="fas fa-box"></i>
                            Paket tersedia
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <h5 class="chart-card-title">
                        <i class="fas fa-chart-line"></i>
                        Grafik Pendapatan
                    </h5>
                    <p class="chart-card-subtitle">6 Bulan Terakhir</p>
                </div>
                <div class="chart-card-actions">
                    <button class="btn-chart-filter active">6M</button>
                    <button class="btn-chart-filter">3M</button>
                    <button class="btn-chart-filter">1M</button>
                </div>
            </div>
            <div class="chart-card-body">
                <div class="chart-wrapper">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Distribution -->
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-card-header">
                <div>
                    <h5 class="chart-card-title">
                        <i class="fas fa-chart-pie"></i>
                        Status Transaksi
                    </h5>
                    <p class="chart-card-subtitle">Distribusi Pembayaran</p>
                </div>
            </div>
            <div class="chart-card-body">
                <div class="chart-wrapper chart-wrapper-doughnut">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-color" style="background: #10b981;"></span>
                        <span class="legend-label">Berhasil</span>
                        <span class="legend-value"><?= $data['stats']['paid_transactions']; ?></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background: #f59e0b;"></span>
                        <span class="legend-label">Pending</span>
                        <span class="legend-value"><?= $data['stats']['pending_transactions']; ?></span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background: #6b7280;"></span>
                        <span class="legend-label">Lainnya</span>
                        <span class="legend-value"><?= $data['stats']['total_transactions'] - $data['stats']['paid_transactions'] - $data['stats']['pending_transactions']; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions Table -->
<div class="row">
    <div class="col-12">
        <div class="table-card">
            <div class="table-card-header">
                <div>
                    <h5 class="table-card-title">
                        <i class="fas fa-receipt"></i>
                        Transaksi Terbaru
                    </h5>
                    <p class="table-card-subtitle">5 transaksi terakhir</p>
                </div>
                <a href="<?= BASEURL; ?>/admin/transactions" class="btn-view-all">
                    Lihat Semua
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['stats']['recent_transactions'])): ?>
                            <?php foreach ($data['stats']['recent_transactions'] as $tx): ?>
                                <tr>
                                    <td>
                                        <span class="order-id">#<?= htmlspecialchars($tx['order_id']); ?></span>
                                    </td>
                                    <td>
                                        <div class="customer-info">
                                            <div class="customer-name"><?= htmlspecialchars($tx['customer_name']); ?></div>
                                            <div class="customer-email"><?= htmlspecialchars($tx['customer_email']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="transaction-date"><?= Formatter::date($tx['transaction_date']); ?></span>
                                    </td>
                                    <td>
                                        <span class="transaction-amount"><?= Formatter::currency($tx['total_amount']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= Formatter::getStatusBadge($tx['payment_status']); ?>">
                                            <?= ucfirst($tx['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= BASEURL; ?>/admin/edit/<?= $tx['id']; ?>" 
                                           class="btn-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p>Belum ada transaksi</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Premium Styles -->
<style>
/* Welcome Section */
.dashboard-welcome {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 2.5rem;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.25);
    margin-bottom: 2rem;
}

.welcome-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    letter-spacing: -0.5px;
}

.text-gradient {
    background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.welcome-subtitle {
    font-size: 0.95rem;
    opacity: 0.9;
    margin: 0;
}

.welcome-date {
    text-align: right;
}

.date-day {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 0.25rem;
}

.date-time {
    font-size: 1.1rem;
    font-weight: 600;
}

/* Stat Cards Premium */
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 0;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.stat-card-inner {
    padding: 1.5rem;
}

.stat-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stat-card-trend {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, 0.03);
    color: var(--card-color-1);
    font-size: 0.875rem;
}

.stat-card-body {
    flex: 1;
}

.stat-card-label {
    color: #64748b;
    font-size: 0.8125rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-card-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.75rem;
    line-height: 1.2;
    letter-spacing: -0.5px;
}

.stat-card-footer {
    display: flex;
    align-items: center;
}

.stat-card-change {
    font-size: 0.75rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 0.375rem;
    font-weight: 500;
}

.stat-card-change i {
    font-size: 0.7rem;
}

.stat-card-change.positive {
    color: #10b981;
}

.stat-card-change.warning {
    color: #f59e0b;
}

/* Card Color Variants */
.stat-card-revenue {
    --card-color-1: #10b981;
    --card-color-2: #34d399;
}

.stat-card-transactions {
    --card-color-1: #3b82f6;
    --card-color-2: #60a5fa;
}

.stat-card-pending {
    --card-color-1: #f59e0b;
    --card-color-2: #fbbf24;
}

.stat-card-tours {
    --card-color-1: #8b5cf6;
    --card-color-2: #a78bfa;
}

/* Chart Cards */
.chart-card, .table-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.chart-card-header, .table-card-header {
    padding: 1.5rem 1.75rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    background: #fafbfc;
}

.chart-card-title, .table-card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 0.25rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.chart-card-title i, .table-card-title i {
    color: #6366f1;
    font-size: 0.9rem;
}

.chart-card-subtitle, .table-card-subtitle {
    font-size: 0.8125rem;
    color: #64748b;
    margin: 0;
}

.chart-card-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-chart-filter {
    padding: 0.375rem 0.75rem;
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    color: #64748b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-chart-filter:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}

.btn-chart-filter.active {
    background: #6366f1;
    border-color: #6366f1;
    color: white;
}

.chart-card-body {
    padding: 1.5rem 1.75rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chart-wrapper {
    position: relative;
    height: 300px;
    width: 100%;
}

.chart-wrapper-doughnut {
    height: 220px;
    margin-bottom: 1rem;
}

.chart-legend {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: auto;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 3px;
    flex-shrink: 0;
}

.legend-label {
    flex: 1;
    color: #64748b;
    font-weight: 500;
}

.legend-value {
    color: #1e293b;
    font-weight: 600;
}

/* Table Card */
.table-card {
    margin-bottom: 0;
}

.table-card-header {
    background: #fafbfc;
}

.btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #6366f1;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
}

.btn-view-all:hover {
    background: #4f46e5;
    color: white;
    transform: translateX(2px);
}

.table-responsive {
    max-height: 500px;
    overflow-y: auto;
}

.table {
    margin: 0;
}

.table thead {
    background: #f8fafc;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table thead th {
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    padding: 1rem 1.75rem;
    border-bottom: 2px solid #e2e8f0;
    white-space: nowrap;
}

.table tbody td {
    padding: 1.25rem 1.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background: #f8fafc;
}

.order-id {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.875rem;
}

.customer-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.customer-name {
    font-weight: 500;
    color: #1e293b;
    font-size: 0.875rem;
}

.customer-email {
    font-size: 0.75rem;
    color: #64748b;
}

.transaction-date {
    color: #475569;
    font-size: 0.875rem;
}

.transaction-amount {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.875rem;
}

.badge {
    padding: 0.375rem 0.75rem;
    font-weight: 500;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border-radius: 6px;
}

.badge-success {
    background: #d1fae5;
    color: #065f46;
}

.badge-warning {
    background: #fef3c7;
    color: #92400e;
}

.badge-danger {
    background: #fee2e2;
    color: #991b1b;
}

.badge-secondary {
    background: #f1f5f9;
    color: #475569;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #475569;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.btn-action:hover {
    background: #6366f1;
    color: white;
    transform: scale(1.05);
}

.empty-state {
    padding: 3rem;
    color: #94a3b8;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state p {
    margin: 0;
    font-size: 0.875rem;
}

/* Responsive */
@media (max-width: 1200px) {
    .stat-card-value {
        font-size: 1.25rem;
    }
}

@media (max-width: 768px) {
    .dashboard-welcome {
        padding: 1.5rem;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
    
    .stat-card-value {
        font-size: 1.125rem;
    }
    
    .chart-wrapper {
        height: 250px;
    }
    
    .chart-wrapper-doughnut {
        height: 180px;
    }
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Revenue Chart Data
const revenueData = <?= json_encode($data['stats']['revenue_by_month']); ?>;

// Prepare chart data
const months = revenueData.map(item => {
    const date = new Date(item.month + '-01');
    return date.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
});
const revenues = revenueData.map(item => parseFloat(item.revenue) || 0);

// Revenue Line Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Pendapatan',
            data: revenues,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.08)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointBackgroundColor: '#6366f1',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointHoverBackgroundColor: '#4f46e5',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(15, 23, 42, 0.95)',
                padding: 12,
                titleFont: {
                    size: 13,
                    weight: '600'
                },
                bodyFont: {
                    size: 13
                },
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 8,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.04)',
                    drawBorder: false
                },
                ticks: {
                    font: {
                        size: 11
                    },
                    color: '#64748b',
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                        } else if (value >= 1000) {
                            return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                        }
                        return 'Rp ' + value;
                    }
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    font: {
                        size: 11
                    },
                    color: '#64748b'
                }
            }
        }
    }
});

// Status Distribution Doughnut Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const paidCount = <?= $data['stats']['paid_transactions']; ?>;
const pendingCount = <?= $data['stats']['pending_transactions']; ?>;
const totalCount = <?= $data['stats']['total_transactions']; ?>;
const otherCount = Math.max(0, totalCount - paidCount - pendingCount);

new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Berhasil', 'Pending', 'Lainnya'],
        datasets: [{
            data: [paidCount, pendingCount, otherCount],
            backgroundColor: [
                '#10b981',
                '#f59e0b',
                '#6b7280'
            ],
            borderColor: '#ffffff',
            borderWidth: 3,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.95)',
                padding: 12,
                titleFont: {
                    size: 13,
                    weight: '600'
                },
                bodyFont: {
                    size: 13
                },
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                        return label + ': ' + value + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});
</script>
