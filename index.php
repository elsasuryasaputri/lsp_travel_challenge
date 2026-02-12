<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}


$data_wisata = [
    ["Bali", 300000, "bali.jpg"],
    ["Lombok", 450000, "lombok.jpg"],
    ["Raja Ampat", 500000, "rajaampat.jpg"]
];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DestinasiKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg bg-info-subtle">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">DestinasiKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#produk">Paket Wisata</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#harga">Daftar Harga</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="pesan.php">Pesan Paket</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">Logout</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container py-5">
            <div class="row align-item-center">
                <div class="col-lg-7">
                    <h1 >Selamat Datang di DestinasiKu.</h1>
                        <p> Liburan Seru 🎒, Hati Pun Rindu. 🏞️</p>
                        <a href="#produk" class="btn btn-primary btn-lg">
                            Lihat Paket</a>
                </div>
                <div class="col-lg-4">
                    <img src="img/hero.jpg" class="card-img-top" alt="...">
                </div>
            </div>
        </div>
    </section>
    
    <section id="produk" class="container my-5">
            <h3 class="text-center">Pilih Tujuan Mu!</h3>
                <div class="row">
                    <?php foreach ($data_wisata as $indexarray => $nilai) { ?>
                <div class="col-md-4">
                <div class="product-card">
                    <img src="img/<?= $nilai[2] ?>" alt="<?= $nilai[2] ?>">
                    <h6 class="mt-2"><?= $nilai[0] ?></h6>
                    <p class="card-text"><strong>Rp<?= number_format($nilai[1], 0, ',', '.')?></strong></p>
                    <a href="pesan.php?indexarray=<?= $indexarray ?>" 
                        class="btn btn-primary mt-2">
                        Pesan Wisata
                    </a>
                </div>
                </div>
                    <?php } ?>
                </div>
    </section>


    <!-- DAFTAR HARGA -->
    <section id="harga" class="container my-5">
        <h3 class="text-center mb-4">Daftar Harga Destinasi</h3>
            <table class="table table-bordered text-center">
                <thead class="table-primary text-white">
                <tr>
                    <th>No</th>
                    <th>Jenis Destinasi</th>
                    <th>Harga</th>
                </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($data_wisata as $wisata) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $wisata[0] ?></td>
                    <td>Rp <?= number_format($wisata[1],0,',','.') ?></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
    </section>


    <div class="container-fluid">
        <section id="tentang">
            <div class="card shadow-lg">
                <div class="card-body text-center">
                    <h2 class="card-title">Tentang Kami</h2>
                    <p class="card-text">Selamat datang di <strong>DestinasiKu</strong>, Kami menyediakan informasi lengkap seperti deskripsi tempat, lokasi, dan rekomendasi aktivitas untuk memudahkan perencanaan perjalanan.</p>
                    <p class="card-text">Kami berlokasi di <strong>Jalan Mahakarya Tuhan V</strong>,Kami berkomitmen menghadirkan informasi yang jelas, akurat, dan mudah diakses agar setiap perjalanan menjadi lebih terencana dan menyenangkan.</p>
                    <p class="card-text">Mari jelajahi keindahan Indonesia bersama DestinasiKu! 🌏✨</p>
                    <hr>
                    <h5>Hubungi Kami</h5>
                    <p><strong>📍 Alamat Travel:</strong>Jalan Mahakarya Tuhan V</p>
                    <p><strong>📞 Telepon:</strong> <a href="tel:[+62895383875089]">+62895383875089</a></p>
                    <p><strong>📧 Email:</strong> <a href="mailto:[rentalkami@gmail.com]">DestinasiKu@gmail.com</a></p>
                    
                        <!-- VIDEO -->
                    <div class="container">
                        <video controls width="90%">
                            <source src="img/video.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer class="text-center py-2 border-top">
        <small>© 2026 DestinasiKu</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>