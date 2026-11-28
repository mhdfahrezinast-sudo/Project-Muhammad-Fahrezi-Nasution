<?php
session_start();
include "koneksi.php";

if (!isset($_GET['id_kamar']) || empty($_GET['id_kamar'])) {
    echo "<script>alert('Pilih kamar terlebih dahulu!'); window.location.href='Room.php';</script>";
    exit;
}

$id_kamar = mysqli_real_escape_string($conn, $_GET['id_kamar']);

$queryKamar = mysqli_query($conn, "
    SELECT k.id_kamar, k.nomor_kamar, k.gambar, k.status,
           t.nama_tipe, t.harga_per_malam, t.kapasitas, t.fasilitas
    FROM kamar k
    JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
    WHERE k.id_kamar = '$id_kamar'
");

if (mysqli_num_rows($queryKamar) == 0) {
    echo "<script>alert('Data kamar tidak ditemukan!'); window.location.href='Room.php';</script>";
    exit;
}

$kamar = mysqli_fetch_assoc($queryKamar);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Room <?= htmlspecialchars($kamar['nomor_kamar']); ?> - Ho-Telyu</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/booking.css">
</head>
<body>

    <header>
        <a href="Room.php" class="logo">
            <i class="fa-solid fa-hotel"></i> Ho-Telyu<span>.com</span>
        </a>

        <div class="user-info">
            <i class="fa-solid fa-shield-halved"></i> Secure Booking
        </div>
    </header>

    <main class="booking-container" id="bookingData"
        data-harga="<?= $kamar['harga_per_malam']; ?>"
        data-status="<?= $kamar['status']; ?>">

        <!-- FORM BOOKING -->
        <section class="form-section">

            <form id="bookingForm"
                onsubmit="event.preventDefault(); validasiBooking();"
                class="card"
                novalidate>

                <input type="hidden" name="id_kamar"
                    value="<?= $kamar['id_kamar']; ?>">

                <!-- DETAIL TAMU -->
                <h2 class="section-title">
                    <i class="fa-regular fa-address-card"></i> Detail Tamu
                </h2>

                <fieldset class="form-fieldset">

                    <!-- Nama -->
                    <div class="form-group">
                        <label for="namaLengkap">Nama Tamu</label>

                        <input type="text"
                            id="namaLengkap"
                            name="namaLengkap"
                            placeholder="Masukkan nama lengkap tamu"
                            required>

                        <small class="error-text" id="errorNama"></small>
                    </div>

                    <!-- Email dan Telepon -->
                    <div class="form-row">

                        <div class="form-group">
                            <label for="email">Alamat Email</label>

                            <input type="email"
                                id="email"
                                name="email"
                                placeholder="email@domain.com"
                                required>

                            <small class="error-text" id="errorEmail"></small>
                        </div>

                        <div class="form-group">
                            <label for="telepon">Nomor Telepon</label>

                            <input type="tel"
                                id="telepon"
                                name="telepon"
                                placeholder="08xxxxxxxxxx"
                                required>

                            <small class="error-text" id="errorTelepon"></small>
                        </div>

                    </div>
                </fieldset>

                <!-- RINCIAN PESANAN -->
                <h2 class="section-title mt-2">
                    <i class="fa-regular fa-calendar-days"></i> Rincian Pesanan
                </h2>

                <fieldset class="form-fieldset">

                    <!-- Check In dan Check Out -->
                    <div class="form-row">

                        <div class="form-group">
                            <label for="checkin">Tanggal Check-In</label>

                            <input type="date"
                                id="checkin"
                                name="checkin"
                                required>

                            <small class="error-text" id="errorCheckin"></small>
                        </div>

                        <div class="form-group">
                            <label for="checkout">Tanggal Check-Out</label>

                            <input type="date"
                                id="checkout"
                                name="checkout"
                                required>

                            <small class="error-text" id="errorCheckout"></small>
                        </div>

                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="form-group">
                        <label>Metode Pembayaran</label>

                        <input type="text"
                            value="Cash (Bayar langsung di Resepsionis)"
                            readonly
                            style="background-color: #f8f9fa; cursor: not-allowed; font-weight: 500; color: var(--telu-red);">

                        <input type="hidden"
                            name="metode_pembayaran"
                            value="Cash">
                    </div>

                </fieldset>
            </form>

        </section>

        <!-- RINGKASAN KAMAR -->
        <aside class="summary-section">

            <div class="card summary-card">

                <div class="room-img-container">

                    <img src="asset/kamar/<?= strtolower($kamar['nama_tipe']); ?>/<?= htmlspecialchars($kamar['gambar']); ?>"
                        alt="Foto Kamar <?= htmlspecialchars($kamar['nomor_kamar']); ?>">

                    <?php if ($kamar['status'] == 1): ?>
                        <span class="status-badge status-available">
                            <i class="fa-solid fa-check"></i> Tersedia
                        </span>
                    <?php else: ?>
                        <span class="status-badge status-unavailable">
                            <i class="fa-solid fa-xmark"></i> Tidak Tersedia
                        </span>
                    <?php endif; ?>

                </div>

                <div class="summary-content">

                    <h1 class="room-title">
                        Room <?= htmlspecialchars($kamar['nomor_kamar']); ?> - <?= htmlspecialchars($kamar['nama_tipe']); ?>
                    </h1>

                    <div class="room-meta">
                        <span>
                            <i class="fa-solid fa-user-group"></i>
                            Maksimal: <?= $kamar['kapasitas']; ?> Orang
                        </span>

                        <span>
                            <i class="fa-solid fa-bell-concierge"></i>
                            Fasilitas: <?= htmlspecialchars($kamar['fasilitas']); ?>
                        </span>
                    </div>

                    <div class="price-tag">
                        Rp <?= number_format($kamar['harga_per_malam'], 0, ',', '.'); ?>
                        <span>/ malam</span>
                    </div>

                    <!-- PERHITUNGAN HARGA -->
                    <div class="calc-details">

                        <div class="calc-row">
                            <span>Durasi Menginap</span>
                            <span id="displayDurasi">0 Malam</span>
                        </div>

                        <div class="calc-row">
                            <span>Harga Kamar</span>
                            <span id="displayHargaDasar">
                                Rp <?= number_format($kamar['harga_per_malam'], 0, ',', '.'); ?>
                            </span>
                        </div>

                        <div class="calc-row total">
                            <span>Total Pembayaran</span>
                            <span id="displayTotal">Rp 0</span>
                        </div>

                    </div>

                    <!-- TOMBOL KONFIRMASI -->
                    <?php if ($kamar['status'] == 1): ?>

                        <button type="submit"
                            id="btnKonfirmasi"
                            class="btn btn-primary"
                            form="bookingForm">
                            Konfirmasi &amp; Lanjutkan
                        </button>

                    <?php else: ?>

                        <button type="button"
                            class="btn btn-primary bg-danger"
                            disabled>
                            Kamar Sedang Penuh
                        </button>

                    <?php endif; ?>

                    <a href="Room.php" class="btn btn-secondary">
                        Batalkan &amp; Kembali
                    </a>

                </div>
            </div>

        </aside>

    </main>

    <script src="js/booking.js?v=4"></script>

</body>
</html>
