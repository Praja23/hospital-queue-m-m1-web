<?php 
include "config/koneksi.php"; // Menghubungkan ke database
$antrian = 0; // Inisialisasi variabel antrian
// Query untuk mengambil antrian yang sudah diproses, dilewati, atau selesai hari ini
$query = mysqli_query($koneksi,"select * from antrian where tgl_masuk = '".date('Y-m-d')."' and status = 'Proses' or tgl_masuk = '".date('Y-m-d')."' and status='Pass' or tgl_masuk = '".date('Y-m-d')."' and status='Done'");
if ($query) {
	if (mysqli_num_rows($query) > 0) {
		if (mysqli_num_rows($query) == 1) {
			$antrian = mysqli_fetch_array($query)['no_antrian']; // Ambil nomor antrian jika hanya 1 data
		}else{
			while ($data = mysqli_fetch_array($query)) {
				$antrian = $data['no_antrian']; // Ambil nomor antrian terakhir jika banyak data
			}
		}
		echo $antrian; // Tampilkan nomor antrian
	}else{
		echo "0"; // Jika tidak ada antrian
	}
}else{
	?>
	<script>
		alert('<?php echo mysqli_error($koneksi) ?>'); // Tampilkan error MySQL
	</script>
	<?php
}
?>