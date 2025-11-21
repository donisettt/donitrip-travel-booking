<!-- CSS Tambahan (diletakkan di sini agar tidak mengganggu style.css) -->
<style>
    .tour-detail-img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .booking-card {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        border-radius: 20px;
        padding: 30px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
        font-weight: 500;
    }

    .info-item i {
        color: #2caeba;
        /* Warna Teal */
        font-size: 1.2rem;
    }

    @media (max-width: 991px) {
        .tour-detail-img {
            height: 250px;
        }
    }
</style>

<div class="container" style="margin-top: 60px; margin-bottom: 50px;">
    <div class="row g-5">

        <!-- Kolom Kiri: Gambar & Deskripsi -->
        <div class="col-lg-8">
            <!-- Judul (Muncul di HP, tersembunyi di Desktop) -->
            <h1 class="fw-bolder mb-3 d-lg-none"><?= $data['tour']['title'] ?></h1>

            <!-- Gambar Utama -->
            <div class="tour-image-container mb-4 position-relative">
                <img src="<?= $data['tour']['image_url'] ?>" class="tour-detail-img" alt="<?= $data['tour']['title'] ?>">

                <!-- Badge (Jika Ada) -->
                <?php if($data['tour']['badge_text']): ?>
                <div class="card-badge bg-light border fw-bold <?= $data['tour']['badge_class'] ?>"
                    style="position: absolute; top: 20px; left: 20px; z-index: 2;">
                    <?= $data['tour']['badge_text'] ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Info Cepat (Durasi, Grup) -->
            <div class="d-flex flex-wrap gap-4 border-top border-bottom py-3 mb-4">
                <div class="info-item">
                    <i class="fa-regular fa-clock"></i>
                    <span><strong>Durasi:</strong> <?= $data['tour']['duration'] ?></span>
                </div>
                <div class="info-item">
                    <i class="fa-regular fa-user"></i>
                    <span><strong>Grup:</strong> <?= $data['tour']['guests'] ?></span>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <span><strong>Lokasi:</strong> <?= $data['tour']['location'] ?></span>
                </div>
            </div>

            <!-- Deskripsi -->
            <h3 class="fw-bold">Tentang Paket Wisata Ini</h3>
            <p class="lh-lg text-muted">
                Jelajahi keindahan <?= $data['tour']['title'] ?> yang menakjubkan. Paket ini mencakup pengalaman
                <?= $data['tour']['duration'] ?> dengan pemandu profesional.
                <br><br>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam scelerisque leo nec eleifend. Phasellus
                ut ex in ante ullamcorper Pellen tesque habitant morbi tristique senectus et netus et malesuada fames ac
                turpis egestas.
                <br><br>
                (Ini adalah deskripsi dummy. Kamu bisa menambahkan kolom `description` di tabel `tours` untuk membuatnya
                dinamis).
            </p>
        </div>

        <!-- Kolom Kanan: Booking Box -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 120px;">
                <!-- Judul (Hanya di Desktop) -->
                <h1 class="fw-bolder mb-3 d-none d-lg-block"><?= $data['tour']['title'] ?></h1>

                <!-- Booking Card -->
                <div class="booking-card">
                    <p class="text-muted mb-1 small">Mulai dari</p>
                    <h2 class="fw-bold text-dark mb-1">
                        Rp <?= number_format($data['tour']['price'], 0, ',', '.') ?>
                    </h2>
                    <span class="text-muted small fw-normal">/ orang (Termasuk pajak)</span>

                    <hr class="my-4">

                    <p class="small text-muted">
                        Pesan sekarang untuk mengamankan tempat Anda. Pembatalan gratis hingga 7 hari sebelum
                        keberangkatan.
                    </p>

                    <!-- Tombol Add to Cart (Logika Login) -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASEURL ?>/cart/add/tour/<?= $data['tour']['id'] ?>"
                        class="btn btn-dark w-100 rounded-pill py-3 fw-bold mt-3">
                        <i class="fa-solid fa-cart-plus me-2"></i> Masukkan Keranjang
                    </a>
                    <?php else: ?>
                    <!-- Jika belum login, tombol ini akan membuka Modal Auth -->
                    <button class="btn btn-dark w-100 rounded-pill py-3 fw-bold mt-3" data-bs-toggle="modal"
                        data-bs-target="#authModal">
                        <i class="fa-solid fa-lock me-2"></i> Login untuk Pesan
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
