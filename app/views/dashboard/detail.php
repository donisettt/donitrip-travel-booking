<?php
require_once __DIR__ . '/../../helpers/Formatter.php';

$tx = $data['transaction'];
$details = $data['details'];
?>

<div class="transaction-detail-container">
    <!-- Header -->
    <div class="detail-header">
        <a href="<?= BASEURL ?>/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat
        </a>
        <h1 class="detail-title">Detail Transaksi</h1>
    </div>

    <div class="detail-content">
        <!-- Invoice Card -->
        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-logo">
                    <i class="fas fa-plane"></i>
                    <span>DoniTrip</span>
                </div>
                <div class="invoice-status">
                    <?php
                    $statusConfig = [
                        'paid' => ['class' => 'status-paid', 'icon' => 'check-circle', 'label' => 'Lunas'],
                        'pending' => ['class' => 'status-pending', 'icon' => 'clock', 'label' => 'Menunggu Pembayaran'],
                        'failed' => ['class' => 'status-failed', 'icon' => 'times-circle', 'label' => 'Gagal'],
                        'cancelled' => ['class' => 'status-cancelled', 'icon' => 'ban', 'label' => 'Dibatalkan']
                    ];
                    $status = $tx['payment_status'];
                    $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    ?>
                    <span class="status-badge-large <?= $config['class'] ?>">
                        <i class="fas fa-<?= $config['icon'] ?>"></i>
                        <?= $config['label'] ?>
                    </span>
                </div>
            </div>

            <div class="invoice-body">
                <!-- Invoice Info -->
                <div class="invoice-info-section">
                    <div class="info-grid">
                        <div class="info-box">
                            <label>Kode Invoice</label>
                            <div class="invoice-code">
                                <i class="fas fa-hashtag"></i>
                                <?= htmlspecialchars($tx['order_id']) ?>
                            </div>
                        </div>
                        <div class="info-box">
                            <label>Tanggal Transaksi</label>
                            <div class="info-value">
                                <i class="fas fa-calendar"></i>
                                <?= Formatter::date($tx['transaction_date'], 'd F Y, H:i') ?> WIB
                            </div>
                        </div>
                        <div class="info-box">
                            <label>Metode Pembayaran</label>
                            <div class="info-value">
                                <i class="fas fa-credit-card"></i>
                                <?= htmlspecialchars(ucfirst($tx['payment_method'])) ?>
                            </div>
                        </div>
                        <div class="info-box">
                            <label>Total Pembayaran</label>
                            <div class="info-value amount-large">
                                <?= Formatter::currency($tx['total_amount']) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="customer-section">
                    <h3 class="section-title">
                        <i class="fas fa-user"></i>
                        Informasi Pelanggan
                    </h3>
                    <div class="customer-info">
                        <div class="customer-item">
                            <span class="customer-label">Nama</span>
                            <span class="customer-value"><?= htmlspecialchars($tx['customer_name']) ?></span>
                        </div>
                        <div class="customer-item">
                            <span class="customer-label">Email</span>
                            <span class="customer-value"><?= htmlspecialchars($tx['customer_email']) ?></span>
                        </div>
                        <div class="customer-item">
                            <span class="customer-label">No. Telepon</span>
                            <span class="customer-value"><?= htmlspecialchars($tx['customer_phone']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="details-section">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Detail Pesanan
                    </h3>
                    <div class="details-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Tipe</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($details as $detail): ?>
                                <tr>
                                    <td>
                                        <div class="product-name">
                                            <?= htmlspecialchars($detail['product_name']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="product-type">
                                            <?= htmlspecialchars(ucfirst($detail['product_type'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <?= Formatter::currency($detail['price']) ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $detail['quantity'] ?? 1 ?>
                                    </td>
                                    <td class="text-right">
                                        <strong><?= Formatter::currency($detail['subtotal']) ?></strong>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="4" class="text-right">
                                        <strong>Total Pembayaran</strong>
                                    </td>
                                    <td class="text-right">
                                        <strong class="total-amount">
                                            <?= Formatter::currency($tx['total_amount']) ?>
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Card -->
        <div class="qr-card">
            <div class="qr-header">
                <h3 class="qr-title">
                    <i class="fas fa-qrcode"></i>
                    Kode Verifikasi
                </h3>
                <p class="qr-subtitle">Scan QR code ini untuk verifikasi transaksi</p>
            </div>
            <div class="qr-body">
                <div class="qr-code-wrapper">
                    <div class="qr-code-container">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode($tx['order_id']) ?>" 
                             alt="QR Code Invoice" 
                             class="qr-code-image">
                    </div>
                    <div class="qr-code-info">
                        <div class="qr-code-text">
                            <i class="fas fa-hashtag"></i>
                            <?= htmlspecialchars($tx['order_id']) ?>
                        </div>
                        <p class="qr-instruction">
                            Tunjukkan QR code ini kepada admin untuk verifikasi pembayaran
                        </p>
                    </div>
                </div>
            </div>
            <div class="qr-footer">
                <button onclick="window.print()" class="btn-print">
                    <i class="fas fa-print"></i>
                    Cetak Invoice
                </button>
                <button onclick="downloadQR()" class="btn-download">
                    <i class="fas fa-download"></i>
                    Download QR Code
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.transaction-detail-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem 1.5rem;
}

/* Header */
.detail-header {
    margin-bottom: 2rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: white;
    color: #475569;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 500;
    margin-bottom: 1rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
    border: 1px solid #e2e8f0;
}

.btn-back:hover {
    background: #f8fafc;
    color: #1e293b;
    transform: translateX(-3px);
}

.detail-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

/* Content Layout */
.detail-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2rem;
}

/* Invoice Card */
.invoice-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

.invoice-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.invoice-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.invoice-logo i {
    font-size: 2rem;
}

.status-badge-large {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.invoice-body {
    padding: 2rem;
}

.invoice-info-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f1f5f9;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.info-box {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-box label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.invoice-code {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.25rem;
    font-weight: 700;
    color: #6366f1;
}

.info-value {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
}

.info-value i {
    color: #94a3b8;
}

.info-value.amount-large {
    font-size: 1.5rem;
    color: #6366f1;
}

/* Customer Section */
.customer-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f1f5f9;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-title i {
    color: #6366f1;
}

.customer-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.customer-item {
    display: flex;
    justify-content: space-between;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 10px;
}

.customer-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.customer-value {
    font-size: 0.95rem;
    color: #1e293b;
    font-weight: 600;
}

/* Details Section */
.details-section {
    margin-bottom: 1rem;
}

.details-table {
    overflow-x: auto;
}

.details-table table {
    width: 100%;
    border-collapse: collapse;
}

.details-table thead {
    background: #f8fafc;
}

.details-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #475569;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0;
}

.details-table th.text-right {
    text-align: right;
}

.details-table th.text-center {
    text-align: center;
}

.details-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
}

.details-table tbody tr:hover {
    background: #f8fafc;
}

.product-name {
    font-weight: 600;
    color: #1e293b;
}

.product-type {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: #e0e7ff;
    color: #6366f1;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.details-table .text-right {
    text-align: right;
}

.details-table .text-center {
    text-align: center;
}

.total-row {
    background: #f8fafc;
    border-top: 2px solid #e2e8f0;
}

.total-row td {
    padding: 1.5rem 1rem;
    font-size: 1.1rem;
}

.total-amount {
    font-size: 1.5rem;
    color: #6366f1;
}

/* QR Code Card */
.qr-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(0, 0, 0, 0.05);
    overflow: hidden;
    height: fit-content;
    position: sticky;
    top: 2rem;
}

.qr-header {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    padding: 1.5rem;
    color: white;
    text-align: center;
}

.qr-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.qr-subtitle {
    font-size: 0.875rem;
    opacity: 0.9;
    margin: 0;
}

.qr-body {
    padding: 2rem;
}

.qr-code-wrapper {
    text-align: center;
}

.qr-code-container {
    background: white;
    padding: 1.5rem;
    border-radius: 16px;
    border: 2px solid #e2e8f0;
    margin-bottom: 1.5rem;
    display: inline-block;
}

.qr-code-image {
    width: 250px;
    height: 250px;
    display: block;
}

.qr-code-info {
    margin-top: 1.5rem;
}

.qr-code-text {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: #f8fafc;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1.1rem;
    color: #6366f1;
    margin-bottom: 1rem;
}

.qr-instruction {
    font-size: 0.875rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

.qr-footer {
    padding: 1.5rem;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.btn-print,
.btn-download {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    padding: 0.875rem 1.5rem;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-print {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    color: white;
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.btn-download {
    background: white;
    color: #475569;
    border: 2px solid #e2e8f0;
}

.btn-download:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Responsive */
@media (max-width: 1024px) {
    .detail-content {
        grid-template-columns: 1fr;
    }

    .qr-card {
        position: static;
    }
}

@media (max-width: 768px) {
    .transaction-detail-container {
        padding: 1rem;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .invoice-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .details-table {
        font-size: 0.875rem;
    }

    .details-table th,
    .details-table td {
        padding: 0.75rem 0.5rem;
    }
}

@media print {
    .btn-back,
    .qr-card {
        display: none;
    }

    .detail-content {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function downloadQR() {
    const qrImage = document.querySelector('.qr-code-image');
    const link = document.createElement('a');
    link.href = qrImage.src;
    link.download = 'QR-<?= htmlspecialchars($tx['order_id']) ?>.png';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

