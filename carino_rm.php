<?php 
	include "config/koneksi.php"; // Menghubungkan ke database

	// Cek apakah nomor RM sudah terdaftar
	$cek = mysqli_num_rows(mysqli_query($koneksi,"select * from pasien where no_rm = '$_GET[p]'"));
	if ($cek > 0) {
		echo "ada"; // Jika RM sudah terdaftar
	}else{
		echo "ga"; // Jika RM belum terdaftar
	}
 ?>