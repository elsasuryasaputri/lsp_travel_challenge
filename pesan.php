<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
// ====================== DATA PAKET WISATA ======================
// Array multidimensi yang berisi:
// [0] = Nama Wisata
// [1] = Harga
// [2] = Nama File Gambar
$data_wisata = [
    ["Bali", 300000, "bali.jpg"],
    ["Lombok", 450000, "lombok.jpg"],
    ["Raja Ampat", 500000, "rajaampat.jpg"]
];

// Mengambil index dari URL (GET)
// Jika tidak ada, default = 0
$id = $_GET['indexarray'] ?? 0;

// Mengambil pilihan wisata dari form POST
// Jika belum ada POST, gunakan default dari array berdasarkan index
$pilihwisata = $_POST['wisata'] ?? $data_wisata[$id][0];

// Mengambil input dari form
// Jika belum diisi, beri nilai kosong agar tidak error
$nama       = $_POST['nama'] ?? '';
$identitas  = $_POST['identitas'] ?? '';
$paket = $_POST['wisata'] ?? $data_wisata[0][0];
$jumlahpeserta    = $_POST['jumlah'] ?? "";
$tanggal    = $_POST['tanggal'] ?? '';

// Checkbox → akan TRUE jika dicentang
$dokumentasi  = isset($_POST['dokumentasi']);
$asuransi  = isset($_POST['asuransi']);
$antarjemput  = isset($_POST['antarjemput']);

// Mengambil harga jenis paket dari radio button
$harga_jenis = $_POST['jenis'] ?? 0;

// Inisialisasi variabel awal
$jenis ='';
$harga = 0;
$diskon = 0;
$total = 0;
$errors = [];

// ====================== MENENTUKAN JENIS PAKET ======================
// Jika harga 200000 → berarti VIP
if ($harga_jenis == 200000) {
    $jenis = 'VIP';
// Jika harga 150000 → berarti Premium
} elseif ($harga_jenis == 150000) {
    $jenis = 'Premium';
// Selain itu → berarti Reguler
} else {
    $jenis = 'Reguler';
}

// ====================== MENCARI HARGA PAKET ======================
// Perulangan untuk mencari paket yang dipilih user
foreach ($data_wisata as $wisata) {
    // Jika nama paket sama dengan pilihan user
    if ($wisata[0] == $paket) {
        $harga = $wisata[1]; // Ambil harga paket
        break; // Hentikan perulangan agar tidak lanjut
    }
}

// ====================== PROSES PERHITUNGAN ======================
// Jika tombol Hitung atau Simpan ditekan
if (isset($_POST['hitung']) || isset($_POST['simpan'])) {

    // Menghitung total dasar:
    // (Harga paket × jumlah peserta) + harga jenis paket
    $total = ($harga * $jumlahpeserta) + $harga_jenis;

    // ================= DISKON =================
    // Jika jumlah peserta 5 atau lebih → diskon 10%
    if ($jumlahpeserta >= 5) {
        $diskon = 0.1 * $total; // Hitung 10% dari total
        $total -= $diskon;      // Kurangi total dengan diskon
    }

    // ================= TAMBAHAN LAYANAN =================
    // Jika dokumentasi dicentang → tambah 500.000
    if ($dokumentasi) {
        $total += 500000;
    }

    // Jika asuransi dicentang → tambah 300.000
    if ($asuransi) {
        $total += 300000;
    }

    // Jika antar jemput dicentang → tambah 400.000
    if ($antarjemput) {
        $total += 400000;
    }
}

// ====================== VALIDASI ======================
if (isset($_POST['hitung']) || isset($_POST['simpan'])) {

    // VALIDASI NIK
    if (strlen($identitas) != 16 || !is_numeric($identitas)) {
        $errors['identitas'] = "NIK harus 16 digit angka!";
    }

    // VALIDASI JUMLAH
    if ($jumlahpeserta <= 0) {
        $errors['jumlah'] = "Jumlah peserta minimal 1 orang!";
    }

    // VALIDASI TANGGAL
    $today = date('Y-m-d');
    if ($tanggal < $today) {
        $errors['tanggal'] = "Tanggal tidak boleh sebelum hari ini!";
    }
}


// ====================== PROSES SIMPAN ======================
// Jika tombol Simpan ditekan DAN tidak ada error
if (isset($_POST['simpan']) && !$errors) {

    // Membuat teks detail pesanan
    $detail_pesanan = "Pesanan Berhasil!\n\n"
    . "Nama: $nama\n"
    . "NIK: $identitas\n"
    . "Paket Wisata: $paket\n"
    . "Jenis Paket: $jenis\n"
    . "Jumlah Peserta: $jumlahpeserta Orang\n"
    . "Tanggal: $tanggal\n"
    . "Diskon: Rp " . number_format($diskon, 0, ',', '.') . "\n"
    . "Total Bayar: Rp " . number_format($total, 0, ',', '.');

    // Menampilkan alert dan kembali ke halaman index
    echo "<script>
        alert(`$detail_pesanan`);
        window.location.href = 'index.php';
    </script>";
    exit(); // Menghentikan program
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan</title>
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
                <a class="nav-link" href="pesan.php">Pesan Paket</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card">
        <div class="card-header text-center bg-info text-white">
            <h5>Form Pemesanan</h5>
        </div>
            <div class="card-body">
                <form method="POST">
                    <label>Nama Pemesan</label>
                    <input type="text" name="nama" class="form-control mb-2" value="<?= $nama ?>">

                    <label>NIK</label><br>
                    <input type="text" name="identitas" class="form-control mb-3 mt-2" 
                    placeholder="Masukkan Nomor Identitas (16 digit)" value="<?= $_POST['identitas'] ?? '' ?>" required>
                    <?php if(isset($errors['identitas'])): ?>
                        <small class="text-danger"><?= $errors['identitas'] ?></small>
                    <?php endif; ?>

                    <label>Paket Wisata</label>
                    <select name="wisata" class="form-control">
                        <?php foreach ($data_wisata as $data) { ?>
                            <option value="<?= $data[0] ?>" 
                                <?= $data[0] == $pilihwisata ? 'selected' : '' ?>>
                                <?= $data[0] ?>
                            </option>
                        <?php } ?>
                    </select>

                     <!-- ================= Jenis Paket ================= -->
                    <label class="fw-bold">Jenis Paket</label><br>
                    <!-- VIP -->
                    <input type="radio" name="jenis" value="200000"
                    <?= ($harga_jenis == 200000) ? 'checked' : '' ?> required>
                    VIP - Rp 200.000
                    <br>
                    <!-- Premium -->
                    <input type="radio" name="jenis" value="150000"
                    <?= ($harga_jenis == 150000) ? 'checked' : '' ?> required>
                    Premium - Rp 150.000
                    <br>
                    <!-- Reguler -->
                    <input type="radio" name="jenis" value="75000"
                    <?= ($harga_jenis == 75000) ? 'checked' : '' ?> required>
                    Reguler - Rp 75.000
                    <br>

                    <div class="mb-3">
                    <label class="form-label">Jumlah Peserta</label>
                    <input type="number" class="form-control" name="jumlah" value="<?= $jumlahpeserta ?>" min="1" required> 
                    <?php if(isset($errors['jumlah'])): ?>
                        <small class="text-danger"><?= $errors['jumlah'] ?></small>
                    <?php endif; ?>

                    <label>Tanggal Keberangkatan</label>
                    <input type="date" name="tanggal" class="form-control mb-2" value="<?= $tanggal ?>" min="<?= date('Y-m-d') ?>">
                    <?php if(isset($errors['tanggal'])): ?>
                        <small class="text-danger"><?= $errors['tanggal'] ?></small>
                    <?php endif; ?>


                    <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="dokumentasi" <?= $dokumentasi?'checked':'' ?>>
                    Termasuk Dokumentasi (Rp 500.000)
                    </div>
                    <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="asuransi" <?= $asuransi?'checked':'' ?>>
                    Termasuk Asuransi (Rp 300.000)
                    </div>
                    <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="antarjemput" <?= $antarjemput?'checked':'' ?>>
                    Termasuk Antar Jemput (Rp 400.000)
                    </div>

                    <label>Total Bayar</label>
                    <input type="text" class="form-control mb-3" value="<?= $total?number_format($total,0,',','.') : '' ?>" readonly>

                        <button name="hitung" class="btn btn-info">Hitung Total</button>
                        <button name="simpan" class="btn btn-primary">Simpan</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                </form>

            </div>
        </div>
    </section>
</body>
</html>