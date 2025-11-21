<style>
    .checkout-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        min-height: 100vh;
        padding: 100px 0 50px;
    }
    
    .checkout-header {
        background: white;
        border-radius: 16px;
        padding: 24px 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-bottom: 32px;
    }
    
    .checkout-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .checkout-form-card {
        background: white;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
    }
    
    .form-section-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-label-premium {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .form-control-premium {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-control-premium:focus {
        border-color: #2dd4bf;
        box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.1);
        outline: none;
    }
    
    .form-select-premium {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-select-premium:focus {
        border-color: #2dd4bf;
        box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.1);
        outline: none;
    }
    
    .form-divider {
        border: none;
        border-top: 2px solid #e5e7eb;
        margin: 32px 0;
    }
</style>

<div class="checkout-page">
    <div class="container">
        <div class="checkout-header">
            <h2>
                <i class="fa-solid fa-clipboard-list" style="color: #2dd4bf;"></i>
                Detail Pemesanan
            </h2>
        </div>

        <form action="<?= BASEURL ?>/checkout/process" method="POST">
            <div class="row g-4">
                <!-- Kolom Kiri: Form Detail Pelanggan -->
                <div class="col-lg-7">
                    <div class="checkout-form-card">
                        <div class="form-section-title">
                            <i class="fa-solid fa-user" style="color: #2dd4bf;"></i>
                            Kontak Pemesan
                        </div>
                        <div class="mb-4">
                            <label class="form-label-premium">
                                <i class="fa-solid fa-id-card" style="font-size: 12px;"></i>
                                Nama Lengkap
                            </label>
                            <input type="text" name="customer_name" class="form-control form-control-premium"
                                value="<?= htmlspecialchars($data['user']['name']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label-premium">
                                <i class="fa-solid fa-envelope" style="font-size: 12px;"></i>
                                Email
                            </label>
                            <input type="email" name="customer_email" class="form-control form-control-premium"
                                value="<?= htmlspecialchars($data['user']['email']) ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label-premium">
                                <i class="fa-solid fa-phone" style="font-size: 12px;"></i>
                                No. Handphone
                            </label>
                            <input type="tel" name="customer_phone" class="form-control form-control-premium"
                                value="<?= htmlspecialchars($data['user']['phone'] ?? '') ?>" 
                                placeholder="Contoh: 081234567890" required>
                        </div>

                        <hr class="form-divider">

                        <div class="form-section-title">
                            <i class="fa-solid fa-id-badge" style="color: #2dd4bf;"></i>
                            Detail Identitas
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">
                                    <i class="fa-solid fa-fingerprint" style="font-size: 12px;"></i>
                                    No. KTP/Identitas
                                </label>
                                <input type="text" name="customer_identity_no" 
                                       class="form-control form-control-premium" 
                                       placeholder="Masukkan nomor identitas" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">
                                    <i class="fa-solid fa-venus-mars" style="font-size: 12px;"></i>
                                    Jenis Kelamin
                                </label>
                                <select name="customer_gender" class="form-select form-select-premium" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Pria">Pria</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Kolom Kanan: Ringkasan & Pembayaran -->
            <div class="col-lg-5">
                <style>
                    .checkout-summary-card {
                        background: white;
                        border-radius: 20px;
                        padding: 28px;
                        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                        border: 1px solid #e5e7eb;
                        position: sticky;
                        top: 100px;
                    }
                    
                    .checkout-summary-header {
                        font-size: 20px;
                        font-weight: 700;
                        color: #1a202c;
                        margin-bottom: 24px;
                        padding-bottom: 16px;
                        border-bottom: 2px solid #f3f4f6;
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }
                    
                    .checkout-item-card {
                        background: #f9fafb;
                        border-radius: 12px;
                        padding: 16px;
                        margin-bottom: 16px;
                        border: 1px solid #e5e7eb;
                    }
                    
                    .checkout-item-header {
                        display: flex;
                        align-items: start;
                        gap: 12px;
                        margin-bottom: 12px;
                    }
                    
                    .checkout-item-image {
                        width: 80px;
                        height: 80px;
                        border-radius: 10px;
                        object-fit: cover;
                        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                    }
                    
                    .checkout-item-info {
                        flex: 1;
                    }
                    
                    .checkout-item-name {
                        font-size: 15px;
                        font-weight: 700;
                        color: #1a202c;
                        margin-bottom: 6px;
                        line-height: 1.4;
                    }
                    
                    .checkout-item-type {
                        display: inline-block;
                        background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
                        color: #854d0e;
                        padding: 3px 10px;
                        border-radius: 6px;
                        font-size: 11px;
                        font-weight: 600;
                        text-transform: capitalize;
                    }
                    
                    .checkout-item-details {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-top: 12px;
                        padding-top: 12px;
                        border-top: 1px solid #e5e7eb;
                    }
                    
                    .checkout-item-qty {
                        font-size: 13px;
                        color: #6b7280;
                        font-weight: 500;
                    }
                    
                    .checkout-item-price {
                        font-size: 16px;
                        font-weight: 700;
                        color: #2dd4bf;
                    }
                    
                    .checkout-divider {
                        border: none;
                        border-top: 2px dashed #e5e7eb;
                        margin: 24px 0;
                    }
                    
                    .payment-method-section {
                        margin: 24px 0;
                    }
                    
                    .payment-method-label {
                        font-size: 16px;
                        font-weight: 700;
                        color: #1a202c;
                        margin-bottom: 12px;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                    }
                    
                    .payment-select {
                        border: 2px solid #e5e7eb;
                        border-radius: 12px;
                        padding: 12px 16px;
                        font-size: 15px;
                        transition: all 0.3s ease;
                        background: white;
                    }
                    
                    .payment-select:focus {
                        border-color: #2dd4bf;
                        box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.1);
                        outline: none;
                    }
                    
                    .checkout-total-section {
                        background: linear-gradient(135deg, #f0fdfa 0%, #e6fffa 100%);
                        border-radius: 14px;
                        padding: 20px;
                        margin: 24px 0;
                        border: 2px solid #2dd4bf;
                    }
                    
                    .checkout-total-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 12px;
                    }
                    
                    .checkout-total-label {
                        font-size: 16px;
                        font-weight: 600;
                        color: #1a202c;
                    }
                    
                    .checkout-total-value {
                        font-size: 28px;
                        font-weight: 800;
                        background: linear-gradient(135deg, #2dd4bf 0%, #2caeba 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                    }
                    
                    .btn-submit-checkout {
                        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
                        color: white;
                        border: none;
                        padding: 18px 32px;
                        border-radius: 14px;
                        font-size: 16px;
                        font-weight: 700;
                        width: 100%;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 16px rgba(26, 32, 44, 0.3);
                        margin-top: 8px;
                    }
                    
                    .btn-submit-checkout:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 8px 24px rgba(26, 32, 44, 0.4);
                        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
                    }
                    
                    .security-badge {
                        text-align: center;
                        margin-top: 16px;
                        padding-top: 16px;
                        border-top: 1px solid #e5e7eb;
                    }
                    
                    .security-badge small {
                        color: #6b7280;
                        font-size: 13px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 6px;
                    }
                </style>
                
                <div class="checkout-summary-card">
                    <div class="checkout-summary-header">
                        <i class="fa-solid fa-receipt" style="color: #2dd4bf;"></i>
                        Ringkasan Pesanan
                    </div>

                    <?php 
                        $totalPrice = 0;
                        foreach ($data['cart_items'] as $item): 
                            $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
                            $itemTotal = $item['price'] * $quantity;
                            $totalPrice += $itemTotal;
                    ?>
                    <div class="checkout-item-card">
                        <div class="checkout-item-header">
                            <img src="<?= $item['image_url'] ?>" 
                                 class="checkout-item-image" 
                                 alt="<?= htmlspecialchars($item['product_name']) ?>">
                            <div class="checkout-item-info">
                                <div class="checkout-item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                                <span class="checkout-item-type">
                                    <i class="fa-solid fa-tag" style="font-size: 9px;"></i>
                                    <?= htmlspecialchars($item['product_type']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="checkout-item-details">
                            <span class="checkout-item-qty">
                                <i class="fa-solid fa-hashtag me-1"></i>
                                <?= $quantity ?>x @ Rp <?= number_format($item['price'], 0, ',', '.') ?>
                            </span>
                            <span class="checkout-item-price">
                                Rp <?= number_format($itemTotal, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <hr class="checkout-divider">

                    <div class="payment-method-section">
                        <div class="payment-method-label">
                            <i class="fa-solid fa-credit-card" style="color: #2dd4bf;"></i>
                            Metode Pembayaran
                        </div>
                        <select name="payment_method" class="form-select payment-select" required>
                            <option value="Bank Transfer">🏦 Bank Transfer (Virtual Account)</option>
                            <option value="E-Wallet">💳 E-Wallet (OVO/Gopay/Dana)</option>
                            <option value="Credit Card">💳 Kartu Kredit</option>
                        </select>
                    </div>

                    <div class="checkout-total-section">
                        <div class="checkout-total-row">
                            <span class="checkout-total-label">
                                <i class="fa-solid fa-calculator me-2"></i>Total Pembayaran
                            </span>
                            <span class="checkout-total-value">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit-checkout">
                        <i class="fa-solid fa-lock me-2"></i>
                        Bayar & Selesaikan Pesanan
                    </button>
                    
                    <div class="security-badge">
                        <small>
                            <i class="fa-solid fa-shield-check" style="color: #2dd4bf;"></i>
                            Transaksi aman & terjamin dengan enkripsi SSL
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
