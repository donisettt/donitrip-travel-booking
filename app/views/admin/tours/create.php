<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="fw-bold h3 mb-4"><?= $data['page_title']; ?></h1>
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/admin/storeTour" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Wisata</label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Pantai Bali Indah" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Lokasi</label>
                            <input type="text" name="location" class="form-control" placeholder="Bali, Indonesia" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control" placeholder="500000" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Durasi</label>
                            <input type="text" name="duration" class="form-control" placeholder="3 Hari 2 Malam" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Kapasitas</label>
                            <input type="text" name="guests" class="form-control" placeholder="2-4 Orang" pattern="[0-9].*" title="Kapasitas harus dimulai dengan angka dan tidak boleh negatif" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">URL Gambar</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://..." required>
                        <div class="form-text">Masukkan link gambar dari internet (Unsplash/Google)</div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= BASEURL; ?>/admin/tours" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">Simpan Data</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>