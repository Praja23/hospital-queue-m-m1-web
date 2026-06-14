<?php 
// Menyertakan file koneksi database
include "../config/koneksi.php";

// Mengambil data user berdasarkan id yang dikirim via GET
$cari = mysqli_fetch_array(mysqli_query($koneksi,"select * from user where id_user = '$_GET[id]'"));

// Memeriksa apakah username yang diinput sama dengan username sebelumnya
if ($_POST['username']==$cari['username']) {
	// Jika username tidak berubah, maka update semua data tanpa cek duplikasi
	$cek = mysqli_query($koneksi,"update user set username='$_POST[username]',password = '$_POST[password]',fullname = '$_POST[fullname]' where id_user = '$_GET[id]'");
	?>
	<script>
		alert('Data user telah di rubah!');
		window.location.href="admin.php?p=u";
	</script>
	<?php
}else{
	// Jika username berubah, maka cek apakah username baru sudah terdaftar
	$cari2 = mysqli_num_rows(mysqli_query($koneksi,"select * from user where username = '$_POST[username]'"));
	if ($cari2 > 0) {
		// Jika username sudah terdaftar, tampilkan pesan error
		?>
		<script>alert('Username telah terdaftar sebelumnya');window.location.href="admin.php?p=u"</script>
		<?php
	}else{
		// Jika username belum terdaftar, update data user
		$cek = mysqli_query($koneksi,"update user set username='$_POST[username]',password = '$_POST[password]',fullname = '$_POST[fullname]' where id_user = '$_GET[id]'");
		?>
		<script>
			alert('Data user telah di rubah!');
			window.location.href="admin.php?p=u";
		</script>

		<?php
	}
}
?>