<?php 
	include "config/koneksi.php"; // Menghubungkan ke database

	// Cek apakah nomor KTP sudah terdaftar
	$cek = mysqli_num_rows(mysqli_query($koneksi,"select * from pasien where no_ktp = '$_GET[p]'"));
	if ($cek > 0) {
		echo "ada"; // Jika KTP sudah terdaftar
	}else{
		echo "ga"; // Jika KTP belum terdaftar
	}
 ?>