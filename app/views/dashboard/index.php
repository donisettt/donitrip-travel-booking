<?php
require_once __DIR__ . '/../../helpers/Formatter.php';
?>

<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="dashboard-header-content">
            <div>
                <h1 class="dashboard-title">
                    <i class="fas fa-receipt"></i>
                    Riwayat Pesanan Saya
                </h1>
                <p class="dashboard-subtitle">Kelola dan lihat detail semua pesanan Anda</p>
            </div>
            <div class="dashboard-header-action">
                <a href="<?= BASEURL ?>/home" class="btn-explore">
                    <i class="fas fa-plus"></i>
                    Pesan Lagi
                </a>
            </div>
        </div>
    </div>

    <?php if (empty($data['transactions'])): ?>
        <!-- Empty State -->
        <div class="empty-state-container">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Pesanan</h3>
                <p class="empty-state-text">
                    Anda belum melakukan pemesanan apapun.<br>
                    Yuk, cari destinasi impian Anda!
                </p>
                <a href="<?= BASEURL ?>/home" class="btn-primary">
                    <i class="fas fa-search"></i>
                    Cari Liburan
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Transactions List -->
        <div class="transactions-grid">
            <?php foreach($data['transactions'] as $tx): ?>
                <div class="transaction-card">
                    <div class="transaction-card-header">
                        <div class="transaction-order-info">
                            <div class="order-id-badge">
                                <i class="fas fa-hashtag"></i>
                                <?= htmlspecialchars($tx['order_id']) ?>
                            </div>
                            <div class="transaction-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?= Formatter::date($tx['transaction_date'], 'd M Y, H:i') ?>
                            </div>
                        </div>
                        <div class="transaction-status">
                            <?php
                            $statusConfig = [
                                'paid' => ['class' => 'status-paid', 'icon' => 'check-circle', 'label' => 'Lunas'],
                                'pending' => ['class' => 'status-pending', 'icon' => 'clock', 'label' => 'Menunggu'],
                                'failed' => ['class' => 'status-failed', 'icon' => 'times-circle', 'label' => 'Gagal'],
                                'cancelled' => ['class' => 'status-cancelled', 'icon' => 'ban', 'label' => 'Dibatalkan']
                            ];
                            $status = $tx['payment_status'];
                            $config = $statusConfig[$status] ?? $statusConfig['pending'];
                            ?>
                            <span class="status-badge <?= $config['class'] ?>">
                                <i class="fas fa-<?= $config['icon'] ?>"></i>
                                <?= $config['label'] ?>
                            </span>
                        </div>
                    </div>

                    <div class="transaction-card-body">
                        <div class="transaction-info-row">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Total Pembayaran
                                </span>
                                <span class="info-value amount">
                                    <?= Formatter::currency($tx['total_amount']) ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-credit-card"></i>
                                    Metode Pembayaran
                                </span>
                                <span class="info-value">
                                    <?= htmlspecialchars(ucfirst($tx['payment_method'])) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="transaction-card-footer">
                        <a href="<?= BASEURL ?>/dashboard/detail/<?= $tx['id'] ?>" class="btn-detail">
                            <i class="fas fa-eye"></i>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem 1.5rem;
}

/* Header Section */
.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 40px rgba(102, 126, 234, 0.25);
    color: white;
}

.dashboard-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.dashboard-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    letter-spacing: -0.5px;
}

.dashboard-title i {
    font-size: 1.75rem;
}

.dashboard-subtitle {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
}

.btn-explore {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1.75rem;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-explore:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    color: white;
}

/* Empty State */
.empty-state-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 3rem;
}

.empty-state {
    text-align: center;
    max-width: 500px;
}

.empty-state-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    color: #6366f1;
}

.empty-state-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.empty-state-text {
    font-size: 1rem;
    color: #64748b;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    color: white;
}

/* Transactions Grid */
.transactions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 1.5rem;
}

/* Transaction Card */
.transaction-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: all 0.3s ease;
}

.transaction-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.transaction-card-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
}

.transaction-order-info {
    flex: 1;
}

.order-id-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: white;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.95rem;
    color: #6366f1;
    margin-bottom: 0.75rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.transaction-date {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #64748b;
}

.transaction-date i {
    color: #94a3b8;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.875rem;
    white-space: nowrap;
}

.status-paid {
    background: #d1fae5;
    color: #065f46;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-failed {
    background: #fee2e2;
    color: #991b1b;
}

.status-cancelled {
    background: #f1f5f9;
    color: #475569;
}

.transaction-card-body {
    padding: 1.5rem;
}

.transaction-info-row {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.info-label i {
    color: #94a3b8;
    font-size: 0.8rem;
}

.info-value {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.95rem;
}

.info-value.amount {
    font-size: 1.25rem;
    color: #6366f1;
}

.transaction-card-footer {
    padding: 1rem 1.5rem;
    background: #fafbfc;
    border-top: 1px solid #e2e8f0;
}

.btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    width: 100%;
    justify-content: center;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
}

.btn-detail:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }

    .dashboard-header {
        padding: 1.5rem;
    }

    .dashboard-title {
        font-size: 1.5rem;
    }

    .dashboard-header-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .transactions-grid {
        grid-template-columns: 1fr;
    }

    .transaction-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
