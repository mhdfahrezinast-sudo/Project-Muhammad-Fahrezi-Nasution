<?php
session_start();
include "koneksi.php";

// Pastikan yang mengakses adalah Admin
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: login_admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aksi = $_POST['aksi'];

    // =======================================================
    // 1. PROSES TAMBAH KAMAR
    // =======================================================
    if ($aksi == 'tambah') {
        $nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
        $id_tipe     = mysqli_real_escape_string($conn, $_POST['id_tipe']);
        $status      = 1; // 1 = Tersedia (Default)

        // Cek apakah nomor kamar sudah ada
        $cek = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE nomor_kamar = '$nomor_kamar'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Error: Nomor Kamar $nomor_kamar sudah terdaftar!'); window.location.href='admin_kamar.php';</script>";
            exit;
        }

        // --- ALGORITMA RENAME & ROUTING FOLDER ---
        
        // Ambil nama tipe kamar (misal: "Single" -> "single")
        $query_tipe = mysqli_query($conn, "SELECT nama_tipe FROM tipe_kamar WHERE id_tipe = '$id_tipe'");
        $data_tipe = mysqli_fetch_assoc($query_tipe);
        $nama_tipe_clean = strtolower(str_replace(' ', '', $data_tipe['nama_tipe']));

        // Tentukan folder tujuan (Contoh: asset/kamar/single/)
        $target_dir = "asset/kamar/" . $nama_tipe_clean . "/";
        
        // Buat foldernya otomatis jika belum ada!
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Hitung jumlah data untuk angka urut gambar
        $query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM kamar WHERE id_tipe = '$id_tipe'");
        $data_count = mysqli_fetch_assoc($query_count);
        $next_num = $data_count['total'] + 1; 

        // Ekstensi dan nama file baru
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = $nama_tipe_clean . $next_num . '.' . $ext;

        // Cek bentrok nama file di folder tersebut
        while(file_exists($target_dir . $nama_file)) {
            $next_num++;
            $nama_file = $nama_tipe_clean . $next_num . '.' . $ext;
        }

        // Pindahkan gambar ke folder spesifik
        $tmp_file  = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp_file, $target_dir . $nama_file);
        
        // --- END ALGORITMA ---

        // Simpan ke database (tetap simpan nama filenya saja, sesuai struktur DB awalmu)
        $query = "INSERT INTO kamar (nomor_kamar, id_tipe, status, gambar) VALUES ('$nomor_kamar', '$id_tipe', '$status', '$nama_file')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_kamar.php");
            exit;
        } else {
            echo "Gagal menambahkan kamar: " . mysqli_error($conn);
        }
    }

    // =======================================================
    // 2. PROSES EDIT KAMAR
    // =======================================================
    else if ($aksi == 'edit') {
        $id_kamar    = mysqli_real_escape_string($conn, $_POST['id_kamar']);
        $id_tipe     = mysqli_real_escape_string($conn, $_POST['id_tipe']);
        $nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
        $fasilitas   = mysqli_real_escape_string($conn, $_POST['fasilitas']);

        // Update teks nomor kamar & fasilitas
        mysqli_query($conn, "UPDATE kamar SET nomor_kamar = '$nomor_kamar' WHERE id_kamar = '$id_kamar'");
        mysqli_query($conn, "UPDATE tipe_kamar SET fasilitas = '$fasilitas' WHERE id_tipe = '$id_tipe'");

        // Jika upload gambar baru saat edit
        if (!empty($_FILES['gambar']['name'])) {
            
            $query_tipe = mysqli_query($conn, "SELECT nama_tipe FROM tipe_kamar WHERE id_tipe = '$id_tipe'");
            $data_tipe = mysqli_fetch_assoc($query_tipe);
            $nama_tipe_clean = strtolower(str_replace(' ', '', $data_tipe['nama_tipe']));

            $target_dir = "asset/kamar/" . $nama_tipe_clean . "/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM kamar WHERE id_tipe = '$id_tipe'");
            $data_count = mysqli_fetch_assoc($query_count);
            $next_num = $data_count['total'] + 1;

            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $nama_file = $nama_tipe_clean . $next_num . '.' . $ext;

            while(file_exists($target_dir . $nama_file)) {
                $next_num++;
                $nama_file = $nama_tipe_clean . $next_num . '.' . $ext;
            }

            $tmp_file  = $_FILES['gambar']['tmp_name'];
            move_uploaded_file($tmp_file, $target_dir . $nama_file);
            
            mysqli_query($conn, "UPDATE kamar SET gambar = '$nama_file' WHERE id_kamar = '$id_kamar'");
        }

        echo "<script>alert('Data kamar berhasil diperbarui!'); window.location.href='admin_kamar.php';</script>";
        exit;
    }

    // =======================================================
    // 3. PROSES HAPUS KAMAR
    // =======================================================
    else if ($aksi == 'hapus') {
        $id_kamar = mysqli_real_escape_string($conn, $_POST['id_kamar']);
        
        $query = "DELETE FROM kamar WHERE id_kamar = '$id_kamar'";
        
        if (mysqli_query($conn, $query)) {
            header("Location: admin_kamar.php");
            exit;
        } else {
            echo "<script>alert('Gagal menghapus! Kamar ini masih terikat dengan data riwayat reservasi tamu.'); window.location.href='admin_kamar.php';</script>";
        }
    }
}
?>