<?php 
include "config/koneksi.php";

// Validasi parameter GET
if (!isset($_GET['p']) || empty($_GET['p'])) {
    echo 'error: Parameter tidak valid';
    exit;
}

// Escape input untuk keamanan
$no_rm = mysqli_real_escape_string($koneksi, $_GET['p']);

// Query dengan error handling
$query = mysqli_query($koneksi, "SELECT * FROM pasien WHERE no_rm='$no_rm'");  

if (!$query) {
    echo 'error: ' . mysqli_error($koneksi);
    exit;
}

$pasien = mysqli_fetch_array($query);

if (!$pasien) {
    echo 'error: Pasien tidak ditemukan';
    exit;
}

// Cek apakah pasien sudah antri hari ini
$cek = mysqli_query($koneksi, "SELECT * FROM antrian WHERE id_pasien = '".$pasien['id_pasien']."' AND tgl_masuk = '".date('Y-m-d')."' AND status = 'Menunggu'");

if (!$cek) {
    echo 'error: ' . mysqli_error($koneksi);
    exit;
}

if (mysqli_num_rows($cek) > 0) {
    // Pasien sudah antri hari ini
    echo 'sedang';
} else {
    // Generate nomor antrian baru
    $query_antrian = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM antrian WHERE tgl_masuk='".date('Y-m-d')."'");
    $data_antrian = mysqli_fetch_array($query_antrian);
    $antrian = $data_antrian['total'] + 1;
    
    // Tambah waktu_masuk dengan time zone WIB
    $tgl_masuk = date('Y-m-d');
    $waktu_masuk = date('Y-m-d H:i:s');
    
    // Insert ke database
    $insert_query = mysqli_query($koneksi, "INSERT INTO antrian (id_antrian, id_pasien, no_antrian, tgl_masuk, waktu_masuk, status) VALUES (NULL, '".$pasien['id_pasien']."', '$antrian', '$tgl_masuk', '$waktu_masuk', 'Menunggu')");
    
    if ($insert_query) {
        echo str_pad($antrian, 3, '0', STR_PAD_LEFT);
    } else {
        echo 'error: ' . mysqli_error($koneksi);
    }
}
?>