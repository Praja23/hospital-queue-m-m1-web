<?php 
	// Menghubungkan ke database
	include "../config/koneksi.php";
	
	// Cek apakah ada pasien lain yang sedang dalam proses
	$cek = mysqli_query($koneksi,"select * from antrian where status ='Proses' ");
	
	// Jika ada pasien yang sedang diproses, tampilkan pesan error
	if (mysqli_num_rows($cek) > 0) {
		?>
	<script>
		alert('Gagal proses.. terdapat pasien lain yang sedang dalam proses');
		window.location.href="admin.php?p=l";
	</script>
		<?php
	}else{	
	// Jika tidak ada pasien yang sedang diproses, update status antrian menjadi 'Proses'
	mysqli_query($koneksi,"update antrian set status = 'Proses' where id_antrian = '$_GET[id]'");
	
	// Insert record ke tabel cek untuk menandai pasien sedang diproses
	mysqli_query($koneksi,"insert into cek (id_antrian) values('$_GET[id]')");
	}
 ?>
 
<!--- Tampilkan pesan sukses dan redirect ke halaman list antrian --->
<script>
 	alert('Pasien mulai di proses');
 	window.location.href="admin.php?p=l";
</script>