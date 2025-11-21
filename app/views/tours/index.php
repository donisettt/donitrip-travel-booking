<div class="container-xl" style="margin-top: 20px;">

    <!-- Header Halaman -->
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Jelajahi Semua Destinasi</h1>
        <p class="text-muted">Temukan surga tersembunyi dan pengalaman tak terlupakan bersama DoniTrip.</p>
    </div>

    <!-- Grid Wisata -->
    <div class="row g-4">
        <?php foreach($data['tours'] as $tour): ?>

        <div class="col-md-6 col-lg-3 mb-5">
            <div class="card card-tour h-100">
                <div class="card-img-wrapper">
                    <img src="<?= $tour['image_url'] ?>" alt="<?= $tour['title'] ?>">

                    <!-- Badge -->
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
                            <span class="fw-bold fs-5">Rp <?= number_format($tour['price'], 0, ',', '.') ?></span>
                            <span class="text-muted small">/ orang</span>
                        </div>

                        <!-- Logic Tombol -->
                        <a href="<?= BASEURL ?>/tours/detail/<?= $tour['id'] ?>"
                            class="btn-book-now text-decoration-none">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
