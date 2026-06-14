<?php 
// Menginclude file koneksi database untuk koneksi ke MySQL
include "../config/koneksi.php";

// Melakukan update data pasien di database berdasarkan id_pasien dari parameter GET dengan data dari form POST
mysqli_query($koneksi,"update pasien set nama_lengkap = '$_POST[nama_lengkap]',no_ktp = '$_POST[no_ktp]',jk = '$_POST[jk]',no_hp = '$_POST[no_hp]',tempat = '$_POST[tempat]',tgl_lahir = '$_POST[tgl_lahir]' where id_pasien = '$_GET[id]'");
?>

<script>
// Menampilkan alert bahwa update berhasil
alert('Update berhasil');

// Redirect kembali ke halaman data pasien
window.location.href="admin.php?p=p";
</script>