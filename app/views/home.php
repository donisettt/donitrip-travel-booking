<section class="hero-section">
    <div class="hero-overlay"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">

            <div class="col-lg-8">

                <div class="badge-highlight">
                    #DoniTripAja
                </div>

                <h1 class="hero-title">
                    Buat Pengalaman <br class="d-lg-none">
                    Liburan <span class="d-lg-none">Kamu</span> <br>
                    Menjadi Berharga
                </h1>

                <p class="text-secondary fs-5 mb-5 pe-lg-5">
                    Nikmati pengalaman berkesan saat liburan <br class="d-lg-none">
                    yang bisa membuat kamu nyaman <br class="d-lg-none">
                    dan meninggalkan kenangan indah.
                </p>

                <div class="d-flex gap-3">
                    <button class="hero-nav-btn"><i class="fa-solid fa-arrow-left"></i></button>
                    <button class="hero-nav-btn"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="col-lg-4 d-none d-lg-block">
                <div class="hero-collage">
                    <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=400&q=80"
                        class="collage-img img-1" alt="Pantai">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=400&q=80"
                        class="collage-img img-2" alt="Santorini">
                    <img src="https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?auto=format&fit=crop&w=400&q=80"
                        class="collage-img img-3" alt="Liburan">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container search-box-container">
    <div class="search-card">
        <ul class="nav search-tabs mb-4">
            <li class="nav-item"><a class="nav-link active" href="#"><i class="fa-solid fa-suitcase"></i>
                    Tours</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Hotels</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Tickets</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Rental</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Activities</a></li>
        </ul>

        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">Lokasi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-0"><i
                            class="fa-solid fa-location-dot text-muted"></i></span>
                    <input type="text" class="form-control border-0 fw-bold shadow-none p-0" value="Kota Bandung, Jawa Barat">
                    <span class="input-group-text bg-white border-0"><i
                            class="fa-solid fa-chevron-down fa-xs"></i></span>
                </div>
                <div class="border-bottom mt-2"></div>
            </div>

            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">Check in</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-0"><i
                            class="fa-regular fa-calendar text-muted"></i></span>
                    <input type="text" class="form-control border-0 fw-bold shadow-none p-0" value="02 Jan 2024">
                    <span class="input-group-text bg-white border-0"><i
                            class="fa-solid fa-chevron-down fa-xs"></i></span>
                </div>
                <div class="border-bottom mt-2"></div>
            </div>

            <div class="col-md-2">
                <label class="form-label text-muted small fw-bold">Check Out</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-0"><i
                            class="fa-regular fa-calendar text-muted"></i></span>
                    <input type="text" class="form-control border-0 fw-bold shadow-none p-0" value="02 Jan 2024">
                    <span class="input-group-text bg-white border-0"><i
                            class="fa-solid fa-chevron-down fa-xs"></i></span>
                </div>
                <div class="border-bottom mt-2"></div>
            </div>

            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">Tamu</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-0"><i
                            class="fa-regular fa-user text-muted"></i></span>
                    <input type="text" class="form-control border-0 fw-bold shadow-none p-0"
                        value="2 dewasa, 2 anak-anak">
                    <span class="input-group-text bg-white border-0"><i
                            class="fa-solid fa-chevron-down fa-xs"></i></span>
                </div>
                <div class="border-bottom mt-2"></div>
            </div>

            <div class="col-md-2">
                <button class="btn btn-search-main">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bolder display-6 mb-2">Kategori Wisata</h2>
                <p class="text-muted mb-0 small">Destinasi favorit pelanggan</p>
            </div>
            <a href="<?= BASEURL ?>/category" class="btn-dark-rounded d-none d-md-inline-flex">Selengkapnya <i
                    class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="scroll-container-horizontal" id="categoryScroll">
            <div class="row flex-nowrap g-3">
                <?php foreach($data['categories'] as $category): ?>
                <div class="col-10 col-md-3">
                    <a href="<?= BASEURL ?>/category/show/<?= $category['id'] ?>" class="text-decoration-none">
                        <div class="cat-card h-100">
                            <div>
                                <img src="<?= htmlspecialchars($category['image_url'] ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=400&q=80') ?>"
                                    class="cat-img" alt="<?= htmlspecialchars($category['name']) ?>">
                                <h5 class="cat-title"><?= htmlspecialchars($category['name']) ?></h5>
                                <p class="cat-subtitle mb-0"><?= $category['tour_count'] ?? 0 ?> Tours Tersedia</p>
                            </div>
                            <div class="d-flex justify-content-end mt-3">
                                <div class="btn-arrow-sm"><i class="fa-solid fa-arrow-right fa-xs"></i></div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="d-md-none mt-4 text-center">
            <a href="<?= BASEURL ?>/category" class="btn-dark-rounded w-100 justify-content-center">Lihat Semua Kategori</a>
        </div>
    </div>
</section>

<section class="py-4 mb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="promo-card promo-blue">
                    <h3 class="promo-title">Waking up <br> in a far <br> away place</h3>
                    <a href="#" class="btn-yellow-cta">View More <i class="fa-solid fa-arrow-right"></i></a>

                    <img src="https://cdn-icons-png.flaticon.com/512/2200/2200326.png" class="promo-img-deco"
                        style="right: -50px; opacity: 0.8;" alt="Travel">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="promo-card promo-pink">
                    <h3 class="promo-title">Big promotion <br> at the end of <br> the year</h3>
                    <a href="#" class="btn-yellow-cta">View More <i class="fa-solid fa-arrow-right"></i></a>

                    <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?auto=format&fit=crop&w=400&q=80"
                        class="promo-img-deco"
                        style="right: -30px; height: 100%; mask-image: linear-gradient(to left, black 80%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 80%, transparent 100%);"
                        alt="Traveler">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 mt-lg-5 mb-5">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <h2 class="section-title">Rekomendasi Wisata</h2>
                <p class="text-muted mb-0">Destinasi favorit berdasarkan ulasan pelanggan</p>
            </div>
        </div>

        <div class="scroll-container-horizontal" id="recommendationScroll">
            <div class="row g-4 d-none d-lg-flex">
                <?php 
            // Kita batasi hanya ambil 3 data pertama untuk desktop agar rapi
            $limit = 3; 
            $count = 0;
            foreach($data['tours'] as $tour): 
                if($count >= $limit) break; // Stop jika sudah 3
            ?>
                <div class="col-lg-4">
                    <div class="card card-tour h-100">
                        <div class="card-img-wrapper">
                            <img src="<?= $tour['image_url'] ?>" alt="<?= $tour['title'] ?>">
                            <?php if($tour['badge_text']): ?>
                            <div class="card-badge bg-light border fw-bold <?= $tour['badge_class'] ?>">
                                <?= $tour['badge_text'] ?>
                            </div>
                            <?php endif; ?>
                            <div class="card-heart"><i class="fa-regular fa-heart"></i></div>
                            <div class="rating-badge text-warning">
                                <i class="fa-solid fa-star"></i> <?= $tour['rating'] ?>
                                <span class="text-muted fw-normal">(<?= $tour['reviews'] ?> reviews)</span>
                            </div>
                        </div>
                        <div class="card-body pt-4">
                            <h5 class="card-title fw-bold mb-3"><?= $tour['title'] ?></h5>
                            <div class="d-flex text-muted small gap-3 mb-4">
                                <span><i class="fa-regular fa-clock"></i> <?= $tour['duration'] ?></span>
                                <span><i class="fa-regular fa-user"></i> <?= $tour['guests'] ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold fs-5">Rp
                                        <?= number_format($tour['price'], 0, ',', '.') ?></span>
                                    <span class="text-muted small">/ orang</span>
                                </div>

                                <a href="<?= BASEURL ?>/tours/detail/<?= $tour['id'] ?>"
                                    class="btn-book-now text-decoration-none">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $count++; endforeach; ?>
            </div>

            <div class="text-center mt-5 d-none d-lg-block">
                <a href="<?= BASEURL ?>/tours" class="btn btn-outline-dark rounded-pill px-5 py-2 fw-bold">
                    Lihat Semua Wisata <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="d-lg-none">
                <div class="scroll-container-horizontal" id="recommendationScroll">
                    <div class="row flex-nowrap g-3">
                        <?php foreach($data['tours'] as $tour): ?>
                        <div class="col-10">
                            <div class="card card-tour h-100">
                                <div class="card-img-wrapper">
                                    <img src="<?= $tour['image_url'] ?>" alt="<?= $tour['title'] ?>">
                                    <?php if($tour['badge_text']): ?>
                                    <div class="card-badge bg-light border fw-bold <?= $tour['badge_class'] ?>">
                                        <?= $tour['badge_text'] ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="card-heart"><i class="fa-regular fa-heart"></i></div>
                                    <div class="rating-badge text-warning">
                                        <i class="fa-solid fa-star"></i> <?= $tour['rating'] ?>
                                    </div>
                                </div>
                                <div class="card-body pt-4">
                                    <h5 class="card-title fw-bold mb-3"><?= $tour['title'] ?></h5>
                                    <div class="d-flex text-muted small gap-3 mb-4">
                                        <span><i class="fa-regular fa-clock"></i> <?= $tour['duration'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold fs-5">Rp
                                                <?= number_format($tour['price'], 0, ',', '.') ?></span>
                                        </div>
                                        <?php if(isset($_SESSION['user_id'])): ?>
                                        <a href="<?= BASEURL ?>/cart/add/tour/<?= $tour['id'] ?>"
                                            class="btn-book-now">Book</a>
                                        <?php else: ?>
                                        <button class="btn-book-now" data-bs-toggle="modal"
                                            data-bs-target="#authModal">Book</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-hotel-bg">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-bold display-6 mb-2 d-none d-md-block">Hotel dengan Nilai Tertinggi</h2>

                <h2 class="fw-bold mb-2 d-md-none mobile-hotel-title">Hotel Nilai Tertinggi</h2>

                <p class="text-muted mb-0">
                    Kualitas sesuai penilaian pelanggan. <br class="d-md-none"> Pesan dengan harga ideal!
                </p>
            </div>

            <div class="d-none d-md-flex gap-2">
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-left"></i></button>
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>

        <div class="scroll-container-horizontal" id="hotelScroll">
            <div class="row flex-nowrap g-3">

                <?php foreach($data['hotels'] as $hotel): ?>
                <div class="col-10 col-md-4">
                    <div class="hotel-card h-100">
                        <div class="hotel-img-wrapper">
                            <img src="<?= $hotel['image_url'] ?>" alt="<?= $hotel['name'] ?>">
                            <div class="card-heart"><i class="fa-regular fa-heart"></i></div>
                        </div>
                        <div class="card-body p-4 position-relative">
                            <div class="pill-rating text-warning border">
                                <i class="fa-solid fa-star"></i> <?= $hotel['rating'] ?> <span
                                    class="text-muted fw-normal">(<?= $hotel['reviews'] ?> reviews)</span>
                            </div>

                            <h5 class="card-title fw-bold mt-2 mb-2"><?= $hotel['name'] ?></h5>
                            <p class="text-muted small mb-4"><i class="fa-solid fa-location-dot me-2"></i>
                                <?= $hotel['location'] ?></p>

                            <div class="mb-4 text-dark small">
                                <?php for($i=0; $i<5; $i++): ?>
                                <i class="fa-solid fa-star text-warning"></i>
                                <?php endfor; ?>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="hotel-price">Rp
                                        <?= number_format($hotel['price'], 0, ',', '.') ?></span>
                                    <span class="text-muted small">/ malam</span>
                                </div>

                                <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="<?= BASEURL ?>/cart/add/hotel/<?= $hotel['id'] ?>"
                                    class="btn-hotel-book">Book Now</a>
                                <?php else: ?>
                                <button class="btn-hotel-book" data-bs-toggle="modal"
                                    data-bs-target="#authModal">Book Now</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</section>

<section class="py-5 mb-5">
    <div class="container">
        <div class="luxury-section-wrapper">
            <div class="row align-items-center">

                <div class="col-lg-5 mb-4 mb-lg-0 text-center text-lg-start">
                    <div class="badge-pill-white mb-3">Easy Payment</div>
                    <h2 class="luxury-title">Liburan Mewah, <br> Pembayaran Mudah</h2>
                    <p class="text-muted mb-0 lh-lg">
                        Nikmati akses eksklusif ke destinasi kelas dunia dengan metode pembayaran yang fleksibel, aman,
                        dan transparan. Wujudkan impian Anda sekarang.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="luxury-gallery">
                        <div class="gallery-main">
                            <img src="https://images.unsplash.com/photo-1580674684081-7617fbf3d745?auto=format&fit=crop&w=400&q=80"
                                class="img-cover rounded-4" alt="Luxury Hotel">
                        </div>

                        <div class="gallery-side">
                            <img src="https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?auto=format&fit=crop&w=400&q=80"
                                class="img-cover rounded-circle" alt="Friends">
                            <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=400&q=80"
                                class="img-cover rounded-pill" alt="Traveler">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="py-5 mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bolder display-6 mb-2">Kenapa Harus DoniTrip?</h2>
            <p class="text-muted">Platform pemesanan terbaik yang dapat Anda percaya</p>
        </div>

        <div class="scroll-container-horizontal" id="whyScroll">
            <div class="row flex-nowrap g-4 mb-5">

                <div class="col-10 col-md-6 col-lg-3">
                    <div class="feature-card bg-soft-teal h-100">
                        <div class="icon-box-sq text-teal">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h5 class="feat-title">Jaminan Keamanan</h5>
                        <p class="feat-desc">
                            Komitmen penuh pada keamanan data pengguna melalui enkripsi canggih dan transaksi terjamin.
                        </p>
                        <a href="#" class="feat-link text-teal">Learn More <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-10 col-md-6 col-lg-3">
                    <div class="feature-card bg-soft-pink h-100">
                        <div class="icon-box-sq text-pink">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h5 class="feat-title">Layanan 24/7</h5>
                        <p class="feat-desc">
                            Tim support kami selalu siap membantu kapanpun dan dimanapun Anda membutuhkan bantuan
                            liburan.
                        </p>
                        <a href="#" class="feat-link text-pink">Learn More <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-10 col-md-6 col-lg-3">
                    <div class="feature-card bg-soft-blue h-100">
                        <div class="icon-box-sq text-blue">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <h5 class="feat-title">Harga Terbaik</h5>
                        <p class="feat-desc">
                            Kami menjamin harga yang kompetitif tanpa biaya tersembunyi. Liburan mewah, harga
                            bersahabat.
                        </p>
                        <a href="#" class="feat-link text-blue">Learn More <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-10 col-md-6 col-lg-3">
                    <div class="feature-card bg-soft-purp h-100">
                        <div class="icon-box-sq text-purp">
                            <i class="fa-solid fa-thumbs-up"></i>
                        </div>
                        <h5 class="feat-title">Pemesanan Mudah</h5>
                        <p class="feat-desc">
                            Antarmuka yang ramah pengguna membuat proses booking tiket dan hotel semudah satu kali klik.
                        </p>
                        <a href="#" class="feat-link text-purp">Learn More <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>

            </div>
        </div>

        <div class="partner-logos-wrapper pt-4">
            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="partner-logo"
                alt="Paypal">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="partner-logo"
                alt="Visa">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="partner-logo"
                alt="Mastercard">
            <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg"
                class="partner-logo" alt="Stripe">
            <img src="https://upload.wikimedia.org/wikipedia/commons/f/f2/Google_Pay_Logo.svg" class="partner-logo"
                alt="Google Pay">
        </div>
    </div>
</section>

<section class="section-rental-bg">
    <div class="container position-relative" style="z-index: 2;">

        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="rental-title mb-2">Armada Pilihan Untuk Perjalanan Anda</h2>
                <p class="text-muted mb-0">Pilih kendaraan terbaik dengan harga kompetitif untuk kenyamanan liburan.
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-left"></i></button>
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>

        <div class="row g-4 mb-5">

            <div class="col-md-4">
                <div class="car-card">
                    <div class="car-img-container">
                        <img src="https://auto2000.co.id/review-produk/_next/image?url=https%3A%2F%2Fastradigitaldigiroomprd.blob.core.windows.net%2Fstorage-prd-001%2F20250708T060530395Ztoyota_hiace_61.webp&w=3840&q=65"
                            alt="HI ACE">
                        <div class="rating-glass"><i class="fa-solid fa-star text-warning"></i> 4.98</div>
                    </div>
                    <div class="car-body">
                        <h3 class="car-title">HI ACE Premio</h3>
                        <span class="car-location"><i class="fa-solid fa-location-dot me-1"></i> Semua Kota</span>

                        <div class="car-specs-clean">
                            <div class="spec-item-clean"><i class="fa-solid fa-gauge-high"></i> 4k km</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-user-group"></i> 10 Seats</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-gas-pump"></i> Pertalite</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-wrapper">
                                <span class="price-tag">1.250.000</span>
                                <span class="price-unit">/ hari </span>
                            </div>
                            <a href="#" class="btn-rent-elegant">Rent Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="car-card">
                    <div class="car-img-container">
                        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj88c67l9t8SaKchOnhYp9ArlGQphmueA4_E3M6EvFN4Tg45zHzLYlegbv8ktvBftXEorm47j6T9HLy37CAVc4FZkZdoI5Aqc58iwCLhdlHyf_vcUHJHXvNIVxBqHzb-A61TYS2raUNJ4w71Cq6t3yRrSIIK1qONW_hK435SLgBXi-oX7b1qvGJBvo1tRc/s563/3.JPG"
                            alt="Innova Reborn 2023">
                        <div class="rating-glass"><i class="fa-solid fa-star text-warning"></i> 4.85</div>
                    </div>
                    <div class="car-body">
                        <h3 class="car-title">Innova Reborn 2023</h3>
                        <span class="car-location"><i class="fa-solid fa-location-dot me-1"></i> Kota Bandung</span>

                        <div class="car-specs-clean">
                            <div class="spec-item-clean"><i class="fa-solid fa-gauge-high"></i> 12k km</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-user-group"></i> 6 Seats</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-gas-pump"></i> Pertalite</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-wrapper">
                                <span class="price-tag">1.750.000</span>
                                <span class="price-unit">/ day</span>
                            </div>
                            <a href="#" class="btn-rent-elegant">Rent Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="car-card">
                    <div class="car-img-container">
                        <img src="https://momobil.id/_next/image?url=https%3A%2F%2Fmomobil.id%2Fnews%2Fwp-content%2Fuploads%2F2023%2F02%2FMazda-CX-5-Anniversary-Edition.jpg&w=3840&q=75"
                            alt="Mazda CX-5">
                        <div class="rating-glass"><i class="fa-solid fa-star text-warning"></i> 5.00</div>
                    </div>
                    <div class="car-body">
                        <h3 class="car-title">SUV Mazda CX-5</h3>
                        <span class="car-location"><i class="fa-solid fa-location-dot me-1"></i> Pangandaran</span>

                        <div class="car-specs-clean">
                            <div class="spec-item-clean"><i class="fa-solid fa-gauge-high"></i> 5k km</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-user-group"></i> 4 Seats</div>
                            <div class="spec-item-clean"><i class="fa-solid fa-gas-pump"></i> Pertamax</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="price-wrapper">
                                <span class="price-tag">3.550.000</span>
                                <span class="price-unit">/ hari</span>
                            </div>
                            <a href="#" class="btn-rent-elegant">Rent Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <h5 class="fw-bold mb-4">Sponshorsip by Brand</h5>
            <div class="d-flex flex-wrap gap-3">
                <div class="brand-pill"><img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Toyota_carlogo.svg/1200px-Toyota_carlogo.svg.png"
                        class="brand-logo-img" alt="Toyota"></div>
                <div class="brand-pill"><img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/38/Honda.svg/2560px-Honda.svg.png"
                        class="brand-logo-img" alt="Honda"></div>
                <div class="brand-pill"><img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/BMW.svg/2048px-BMW.svg.png"
                        class="brand-logo-img" alt="BMW"></div>
                <div class="brand-pill"><img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/90/Mercedes-Logo.svg/1024px-Mercedes-Logo.svg.png"
                        class="brand-logo-img" alt="Mercedes"></div>
                <div class="brand-pill"><img src="https://upload.wikimedia.org/wikipedia/commons/e/e8/Tesla_logo.png"
                        class="brand-logo-img" alt="Tesla"></div>
                <div class="brand-pill"><img
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/Hyundai_Motor_Company_logo.svg/2560px-Hyundai_Motor_Company_logo.svg.png"
                        class="brand-logo-img" alt="Hyundai"></div>
            </div>
        </div>
    </div>
</section>

<section class="testi-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <div class="badge-yellow-pill">
                    <i class="fa-regular fa-comment-dots text-warning"></i> Testimonials
                </div>
                <h2 class="section-title-compact mb-0">Cerita Perjalanan <br> Bersama DoniTrip</h2>
            </div>

            <div class="d-flex gap-2">
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-left"></i></button>
                <button class="btn-nav-circle"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>

        <div class="scroll-container-horizontal" id="testiScroll">
            <div class="row flex-nowrap g-3">

                <div class="col-10 col-md-4">
                    <div class="testi-card">
                        <div class="testi-content">
                            <h5 class="testi-quote-title">Sistem Booking Tercepat!</h5>
                            <p class="testi-text">
                                DoniTrip membuat perencanaan liburan saya sangat mudah. Semua terorganisir dengan rapi.
                                Sangat merekomendasikan!
                            </p>
                        </div>
                        <div class="user-profile">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80"
                                class="user-avatar" alt="User">
                            <div class="user-info">
                                <h6>Amanda Putri</h6>
                                <span>Jakarta, Indonesia</span>
                            </div>
                            <div class="star-rating-lg">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-10 col-md-4">
                    <div class="testi-card">
                        <div class="testi-content">
                            <h5 class="testi-quote-title">Layanan Prima!</h5>
                            <p class="testi-text">
                                Saya sering mencari promo, dan DoniTrip selalu menawarkan harga yang paling kompetitif.
                                Customer service sangat responsif.
                            </p>
                        </div>
                        <div class="user-profile">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80"
                                class="user-avatar" alt="User">
                            <div class="user-info">
                                <h6>Bayu Nugraha</h6>
                                <span>Surabaya, Indonesia</span>
                            </div>
                            <div class="star-rating-lg">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-10 col-md-4">
                    <div class="testi-card">
                        <div class="testi-content">
                            <h5 class="testi-quote-title">Impian Jadi Nyata!</h5>
                            <p class="testi-text">
                                Berkat DoniTrip, saya bisa mewujudkan impian liburan ke Bali dengan mudah. Pilihan hotel
                                dan tour-nya beragam.
                            </p>
                        </div>
                        <div class="user-profile">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80"
                                class="user-avatar" alt="User">
                            <div class="user-info">
                                <h6>Citra Dewi</h6>
                                <span>Medan, Indonesia</span>
                            </div>
                            <div class="star-rating-lg">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="blog-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title-compact mb-2">Jurnal Perjalanan</h2>
                <p class="text-muted mb-0">Inspirasi destinasi dan tips cerdas untuk petualangan.</p>
            </div>
            <a href="#" class="btn-view-all">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="scroll-container-horizontal" id="blogScroll">
            <div class="row flex-nowrap g-3">

                <div class="col-10 col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=600&q=80"
                                alt="Travel Guide">
                            <div class="blog-cat-badge">Tips</div>
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span>18 NOV 2025</span> • <span>6 MIN READ</span>
                            </div>
                            <h5 class="blog-title">Panduan Packing Praktis: 10 Tips agar Koper Muat Banyak</h5>
                            <div class="mt-4">
                                <a href="#" class="link-read-more">Baca Artikel <i
                                        class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-10 col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1507608616759-54f48f0af0ee?auto=format&fit=crop&w=600&q=80"
                                alt="Budget Travel">
                            <div class="blog-cat-badge">Budget</div>
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span>16 NOV 2025</span> • <span>5 MIN READ</span>
                            </div>
                            <h5 class="blog-title">Liburan Mewah tapi Hemat? Ini Rahasia Travel Hacks-nya!</h5>
                            <div class="mt-4">
                                <a href="#" class="link-read-more">Baca Artikel <i
                                        class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-10 col-md-4">
                    <div class="blog-card">
                        <div class="blog-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=600&q=80"
                                alt="Hidden Gem">
                            <div class="blog-cat-badge">Discovery</div>
                        </div>
                        <div class="blog-body">
                            <div class="blog-meta">
                                <span>10 NOV 2025</span> • <span>8 MIN READ</span>
                            </div>
                            <h5 class="blog-title">Menjelajahi Surga Tersembunyi di Indonesia Timur</h5>
                            <div class="mt-4">
                                <a href="#" class="link-read-more">Baca Artikel <i
                                        class="fa-solid fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
