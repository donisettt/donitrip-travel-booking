<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <!-- Menentukan viewport agar website responsif di berbagai perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DoniTrip - Buat Pengalaman Liburan</title>

    <!-- Memuat stylesheet Bootstrap 5 dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Memuat ikon Font Awesome 6 dari CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Memuat stylesheet kustom (style.css) -->
    <!-- BASEURL diasumsikan adalah konstanta PHP yang menyimpan URL dasar situs -->
    <link rel="stylesheet" href="<?= BASEURL ?>/css/style.css">
</head>

<body>

    <!-- Awal bagian Navbar (Bilah Navigasi) -->
    <!-- 'navbar-expand-lg' berarti navbar akan 'melebar' (tampil penuh) di layar 'large' ke atas, dan 'collaps' (tersembunyi di balik tombol) di layar di bawahnya -->
    <!-- 'fixed-top' membuat navbar tetap berada di bagian atas layar saat halaman di-scroll -->
    <!-- 'shadow-sm' memberikan efek bayangan tipis -->
    <nav class="navbar navbar-expand-lg bg-white py-3 fixed-top shadow-sm">
        <div class="container">

            <!-- Brand/Logo Website -->
            <a class="navbar-brand" href="<?= BASEURL ?>">
                <i class="fa-solid fa-umbrella-beach text-warning"></i> DoniTrip
            </a>

            <!-- Tombol "Hamburger" untuk tampilan mobile -->
            <!-- Tombol ini hanya muncul di layar kecil (di bawah 'lg') -->
            <!-- 'data-bs-toggle="collapse"' dan 'data-bs-target="#navbarNav"' adalah atribut Bootstrap JS -->
            <!-- Mereka memberitahu tombol ini untuk membuka/menutup div dengan id "navbarNav" -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Awal Blok PHP untuk menentukan halaman aktif -->
            <?php
            // Ambil parameter 'url' dari URL (via .htaccess/routing). Jika tidak ada (halaman utama), set default ke 'home'.
            $current_url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
            // Bersihkan '/' di akhir URL jika ada, untuk konsistensi
            
            // Pecah URL berdasarkan '/' untuk mendapatkan segmen-segmennya
            $url_segments = explode('/', $current_url);
            
            // Ambil segmen pertama (cth: 'home', 'tours', 'destinations') sebagai penanda halaman saat ini
            $page = $url_segments[0];
            ?>
            <!-- Akhir Blok PHP -->

            <!-- Div ini berisi item-item navigasi yang akan disembunyikan di layar kecil -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Awal daftar menu navigasi -->
                <!-- 'mx-auto' menempatkan daftar ini di tengah navbar (pada layar 'lg' ke atas) -->
                <!-- 'mb-3 mb-lg-0' memberikan margin bawah di tampilan mobile, tapi tidak di desktop -->
                <ul class="navbar-nav mx-auto gap-2 mb-3 mb-lg-0 text-center pt-3 pt-lg-0">
                    <li class="nav-item">
                        <!-- Logika PHP (Ternary Operator): -->
                        <!-- Jika $page (dari blok PHP di atas) sama dengan 'home', maka tambahkan class 'active'. -->
                        <!-- Jika tidak, jangan tambahkan class apapun (string kosong). -->
                        <a class="nav-link <?= $page == 'home' ? 'active' : '' ?>" href="<?= BASEURL ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'tours' ? 'active' : '' ?>"
                            href="<?= BASEURL ?>/tours">Tours</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'destinations' ? 'active' : '' ?>"
                            href="<?= BASEURL ?>/destinations">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'activities' ? 'active' : '' ?>"
                            href="<?= BASEURL ?>/activities">Activities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'hotels' ? 'active' : '' ?>"
                            href="<?= BASEURL ?>/hotels">Hotel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page == 'rentals' ? 'active' : '' ?>"
                            href="<?= BASEURL ?>/rentals">Rental</a>
                    </li>
                </ul>
                <!-- Akhir daftar menu navigasi -->

                <!-- Awal bagian kanan navbar (Tombol/Menu User) -->
                <!-- Menggunakan d-flex untuk mengatur layout tombol login/menu user -->
                <div
                    class="d-flex flex-column flex-lg-row align-items-center gap-3 justify-content-center pb-3 pb-lg-0">

                    <!-- Cek apakah user sudah login (dengan memeriksa apakah 'user_id' ada di session) -->
                    <?php if(isset($_SESSION['user_id'])): ?>

                    <!-- JIKA SUDAH LOGIN: Tampilkan dropdown menu user -->
                    <div class="dropdown">
                        <!-- Tombol untuk memicu dropdown -->
                        <button class="btn btn-outline-dark rounded-pill fw-bold dropdown-toggle px-4" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-user me-1"></i>
                            <!-- Ambil nama user dari session, pecah berdasarkan spasi, dan tampilkan hanya nama pertamanya -->
                            <?= explode(' ', $_SESSION['user_name'])[0] ?>
                        </button>

                        <!-- Daftar item di dalam dropdown -->
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 text-center text-lg-start">

                            <!-- Cek apakah role user yang login adalah 'admin' -->
                            <?php if($_SESSION['user_role'] == 'admin'): ?>
                            <!-- Jika 'admin', tampilkan link ke Dashboard Admin -->
                            <li><a class="dropdown-item" href="<?= BASEURL ?>/admin">Dashboard Admin</a></li>
                            <?php else: ?>
                            <!-- Jika BUKAN 'admin' (user biasa), tampilkan link ke Pesanan Saya -->
                            <li><a class="dropdown-item" href="<?= BASEURL ?>/dashboard">Pesanan Saya</a></li>
                            <?php endif; ?>

                            <!-- Garis pemisah dalam dropdown -->
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!-- Link untuk logout -->
                            <li><a class="dropdown-item text-danger" href="<?= BASEURL ?>/auth/logout">Keluar</a></li>
                        </ul>
                    </div>

                    <?php else: ?>

                    <!-- JIKA BELUM LOGIN: Tampilkan tombol Login -->
                    <!-- Tombol ini memicu modal (popup) saat diklik -->
                    <!-- 'data-bs-toggle="modal"' dan 'data-bs-target="#authModal"' memberitahu Bootstrap JS -->
                    <!-- untuk membuka modal dengan id "authModal" saat tombol ini diklik -->
                    <button class="btn btn-login w-100 w-lg-auto" data-bs-toggle="modal" data-bs-target="#authModal">
                        Login
                    </button>

                    <?php endif; ?>
                    <!-- Akhir dari cek kondisi login (if/else) -->
                </div>
                <!-- Akhir bagian kanan navbar -->

            </div>
            <!-- Akhir div 'collapse' -->
        </div>
        <!-- Akhir div 'container' -->
    </nav>
    <!-- Akhir bagian Navbar -->


    <!-- Div Kosong (Spacer) -->
    <!-- Karena navbar menggunakan 'fixed-top', navbar "keluar" dari alur normal dokumen. -->
    <!-- Ini berarti konten halaman berikutnya (di luar file header ini) akan dimulai dari paling atas layar, -->
    <!-- di BELAKANG navbar yang menempel. -->
    <!-- Div kosong ini berfungsi sebagai "pendorong" atau "spacer" untuk "mendorong" konten halaman -->
    <!-- agar dimulai di bawah navbar. Tingginya (80px) harus disesuaikan dengan tinggi navbar Anda. -->
    <div style="height: 80px;"></div>

<!-- Tag </html> dan </body> ditutup di file lain (footer.php) -->
