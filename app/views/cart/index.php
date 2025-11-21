<style>
    .cart-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        min-height: 100vh;
        padding: 100px 0 50px;
    }
    
    .cart-header {
        background: white;
        border-radius: 16px;
        padding: 24px 32px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        margin-bottom: 24px;
    }
    
    .cart-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .cart-header .badge-count {
        background: linear-gradient(135deg, #2dd4bf 0%, #2caeba 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .cart-item-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .cart-item-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .cart-item-image {
        width: 140px;
        height: 140px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .cart-item-info h5 {
        font-size: 18px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    
    .cart-item-type {
        display: inline-block;
        background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);
        color: #854d0e;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        margin-bottom: 12px;
    }
    
    .cart-item-price {
        font-size: 22px;
        font-weight: 700;
        color: #2dd4bf;
        margin-top: 12px;
    }
    
    .cart-item-price .currency {
        font-size: 16px;
        margin-right: 4px;
    }
    
    .btn-delete-item {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-delete-item:hover {
        background: #fecaca;
        transform: scale(1.05);
        color: #b91c1c;
    }
    
    .summary-card {
        background: white;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid #e5e7eb;
        position: sticky;
        top: 100px;
    }
    
    .summary-header {
        font-size: 20px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        font-size: 15px;
    }
    
    .summary-row-label {
        color: #6b7280;
        font-weight: 500;
    }
    
    .summary-row-value {
        color: #1a202c;
        font-weight: 600;
    }
    
    .summary-divider {
        border: none;
        border-top: 2px dashed #e5e7eb;
        margin: 20px 0;
    }
    
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        margin-top: 8px;
    }
    
    .summary-total-label {
        font-size: 18px;
        font-weight: 700;
        color: #1a202c;
    }
    
    .summary-total-value {
        font-size: 26px;
        font-weight: 800;
        background: linear-gradient(135deg, #2dd4bf 0%, #2caeba 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .btn-checkout {
        background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(26, 32, 44, 0.3);
        margin-top: 24px;
    }
    
    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26, 32, 44, 0.4);
        background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
    }
    
    .empty-cart {
        background: white;
        border-radius: 20px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
    
    .empty-cart-icon {
        font-size: 80px;
        color: #d1d5db;
        margin-bottom: 24px;
    }
    
    .empty-cart h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 12px;
    }
    
    .empty-cart p {
        color: #6b7280;
        font-size: 16px;
        margin-bottom: 32px;
    }
    
    .btn-browse {
        background: linear-gradient(135deg, #2dd4bf 0%, #2caeba 100%);
        color: white;
        border: none;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 16px rgba(45, 212, 191, 0.3);
    }
    
    .btn-browse:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(45, 212, 191, 0.4);
        color: white;
    }
    
    @media (max-width: 768px) {
        .cart-item-image {
            width: 100%;
            height: 200px;
            margin-bottom: 16px;
        }
        
        .summary-card {
            position: relative;
            top: 0;
            margin-top: 24px;
        }
    }
</style>

<div class="cart-page">
    <div class="container">
        <div class="cart-header">
            <h2>
                <i class="fa-solid fa-cart-shopping" style="color: #2dd4bf;"></i>
                Keranjang Belanja
                <?php if (!empty($data['cart_items'])): ?>
                <span class="badge-count"><?= count($data['cart_items']) ?> Item</span>
                <?php endif; ?>
            </h2>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <?php if (empty($data['cart_items'])): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <h3>Keranjang Kamu Masih Kosong</h3>
                    <p>Yuk, mulai jelajahi destinasi liburan impianmu dan tambahkan ke keranjang!</p>
                    <a href="<?= BASEURL ?>" class="btn-browse">
                        <i class="fa-solid fa-compass me-2"></i>Jelajahi Destinasi
                    </a>
                </div>
                <?php else: ?>
                <?php 
                    $totalPrice = 0;
                    foreach ($data['cart_items'] as $item): 
                        $totalPrice += isset($item['quantity']) ? ($item['price'] * $item['quantity']) : $item['price'];
                ?>
                <div class="cart-item-card">
                    <div class="row align-items-center">
                        <div class="col-md-3 col-12 mb-3 mb-md-0">
                            <img src="<?= $item['image_url'] ?>" 
                                 class="cart-item-image w-100" 
                                 alt="<?= htmlspecialchars($item['product_name']) ?>">
                        </div>
                        <div class="col-md-7 col-12">
                            <div class="cart-item-info">
                                <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                                <span class="cart-item-type">
                                    <i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($item['product_type']) ?>
                                </span>
                                <div class="cart-item-price">
                                    <span class="currency">Rp</span>
                                    <?= number_format(isset($item['quantity']) ? ($item['price'] * $item['quantity']) : $item['price'], 0, ',', '.') ?>
                                </div>
                                <?php if (isset($item['quantity']) && $item['quantity'] > 1): ?>
                                <div class="mt-2">
                                    <small class="text-muted"><?= $item['quantity'] ?>x @ Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-2 col-12 text-md-end text-start">
                            <a href="<?= BASEURL ?>/cart/delete/<?= $item['id'] ?>"
                               class="btn-delete-item"
                               onclick="return confirm('Yakin ingin menghapus item ini dari keranjang?')"
                               title="Hapus Item">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <?php if (!empty($data['cart_items'])): ?>
                <div class="summary-card">
                    <div class="summary-header">
                        <i class="fa-solid fa-receipt me-2" style="color: #2dd4bf;"></i>
                        Ringkasan Pesanan
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-row-label">
                            <i class="fa-solid fa-box me-1"></i>Total Item
                        </span>
                        <span class="summary-row-value"><?= count($data['cart_items']) ?> Item</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-row-label">
                            <i class="fa-solid fa-tag me-1"></i>Subtotal
                        </span>
                        <span class="summary-row-value">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>
                    
                    <hr class="summary-divider">
                    
                    <div class="summary-total">
                        <span class="summary-total-label">Total Pembayaran</span>
                        <span class="summary-total-value">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                    </div>
                    
                    <a href="<?= BASEURL ?>/checkout" class="btn-checkout">
                        <i class="fa-solid fa-credit-card me-2"></i>
                        Lanjut ke Pembayaran
                    </a>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fa-solid fa-shield-check me-1" style="color: #2dd4bf;"></i>
                            Transaksi aman & terjamin
                        </small>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
