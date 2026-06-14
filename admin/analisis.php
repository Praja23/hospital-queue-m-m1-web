<?php
include "../config/koneksi.php"; // Menginclude file koneksi database
@session_start(); // Memulai session
if (@$_SESSION['id_user'] == null) { // Jika session id_user tidak ada (belum login)
?>
<script>window.location.href="../index.php"</script> // Redirect ke index.php
<?php
}
?>

<section id="basic-examples">
    <div class="row">
        <div class="col-xs-12 mt-1 mb-3">
            <h4 class="">Analisis Data Antrian</h4>
            <form method="get" action="admin.php"> 
                <input type="hidden" name="p" value="a"> 
                <select name="mode" class="form-control" style="width: 150px; display: inline;"> 
                    <option value="all" <?php echo @$_GET['mode'] != 'day' ? 'selected' : ''; ?>>Seluruh Data</option> 
                    <option value="day" <?php echo @$_GET['mode'] == 'day' ? 'selected' : ''; ?>>Per Hari</option> 
                </select>
            
                <?php if (@$_GET['mode'] == 'day'): ?> 
                    <input type="date" name="tanggal" value="<?php echo @$_GET['tanggal'] ?: '2025-12-01'; ?>" class="form-control" style="width: 200px; display: inline;">
                <?php endif; ?>
                <button type="submit" class="btn btn-outline-primary">Analisis</button> 
            </form>
            <hr>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-block">
                    <h3>Statistik Antrian</h3>
                    <?php
                    $mode = @$_GET['mode'] ?: 'all'; // Ambil mode dari GET, default all
                    $tanggal = @$_GET['tanggal'] ?: ''; // Ambil tanggal dari GET, default kosong
                    $url = "http://localhost:5000/api/analisis"; // URL API analisis
                    if ($mode == 'day' && $tanggal) { // Jika mode day dan tanggal ada
                        $url .= "?tanggal=" . urlencode($tanggal); // Tambahkan parameter tanggal ke URL
                    }
                    $json = @file_get_contents($url); // Ambil data dari API
                    $data = json_decode($json, true); // Decode JSON menjadi array

                    if (!$data || isset($data['error'])) { // Jika data tidak ada atau ada error
                        echo "<p class='text-info'>Tidak ada data untuk tanggal ini.</p>"; // Tampilkan pesan
                    } else {
                        if (isset($data['warning'])) { // Jika ada warning
                            echo "<p class='text-warning'>" . htmlspecialchars($data['warning']) . "</p>"; // Tampilkan warning
                        }
                        
                        // Cek jika ada data pasien
                        if ($data['total_pasien'] > 0) { // Jika total pasien lebih dari 0
                            echo "<table class='table table-hover table-striped table-bordered'>"; // Buat tabel
                            echo "<tr><td><b>Tanggal</b></td><td>" . htmlspecialchars($data['tanggal']) . "</td></tr>"; // Tampilkan tanggal
                            echo "<tr><td><b>Total Pasien</b></td><td>" . $data['total_pasien'] . " pasien</td></tr>"; // Tampilkan total pasien
                            echo "<tr><td><b>Distribusi Status</b></td><td>Done: " . ($data['distribusi_status']['Done'] ?? 0) . " pasien</td></tr>"; // Tampilkan distribusi status
                            
                            // PARAMETER DASAR SISTEM - TAMBAHKAN NULL COALESCING
                            echo "<tr class='table-primary'><td colspan='2'><b>PARAMETER DASAR SISTEM</b></td></tr>"; // Header parameter dasar
                            echo "<tr><td><b>Tingkat Kedatangan (λ)</b></td><td>" . number_format($data['lambda_per_jam'] ?? 0, 3) . " pasien/jam</td></tr>"; // Tampilkan lambda
                            echo "<tr><td><b>Tingkat Pelayanan (μ)</b></td><td>" . number_format($data['mu_per_jam'] ?? 0, 3) . " pasien/jam</td></tr>"; // Tampilkan mu
                            echo "<tr><td><b>Waktu Pelayanan Rata-rata</b></td><td>" . number_format($data['waktu_pelayanan_rata_rata'] ?? 0, 3) . " menit/pasien</td></tr>"; // Tampilkan waktu pelayanan rata-rata
                            echo "<tr><td><b>Durasi Observasi</b></td><td>" . number_format($data['periode_observasi_jam'] ?? 0, 3) . " jam</td></tr>"; // Tampilkan durasi observasi
                            
                            // 6 PARAMETER UTAMA M/M/1 - TAMBAHKAN NULL COALESCING
                            echo "<tr class='table-success'><td colspan='2'><b>PARAMETER M/M/1 TEORITIS</b></td></tr>"; // Header parameter M/M/1
                            echo "<tr><td><b>Probabilitas Sistem Kosong (P₀)</b></td><td>" . number_format($data['probabilitas_kosong'] ?? 0, 2) . " %</td></tr>"; // Tampilkan probabilitas sistem kosong
                            echo "<tr><td><b>Utilisasi Server (ρ)</b></td><td>" . number_format(($data['utilisasi_server'] ?? 0) * 100, 2) . " %</td></tr>"; // Tampilkan utilisasi server
                            echo "<tr><td><b>Panjang Antrian Rata-rata (Lq)</b></td><td>" . number_format($data['panjang_antrian_rata_rata'] ?? 0, 3) . " pasien</td></tr>"; // Tampilkan panjang antrian rata-rata
                            echo "<tr><td><b>Panjang Sistem Rata-rata (Ls)</b></td><td>" . number_format($data['panjang_sistem_rata_rata'] ?? 0, 3) . " pasien</td></tr>"; // Tampilkan panjang sistem rata-rata
                            echo "<tr><td><b>Waktu Tunggu Antrian Rata-rata (Wq)</b></td><td>" . number_format($data['waktu_tunggu_antrian_rata_rata'] ?? 0, 3) . " menit</td></tr>"; // Tampilkan waktu tunggu antrian rata-rata
                            echo "<tr><td><b>Waktu Tunggu Total Rata-rata (Ws)</b></td><td>" . number_format($data['waktu_tunggu_total_rata_rata'] ?? 0, 3) . " menit</td></tr>"; // Tampilkan waktu tunggu total rata-rata
                            
                            if (isset($data['catatan'])) { // Jika ada catatan
                                echo "<tr><td colspan='2'><small><i>" . htmlspecialchars($data['catatan']) . "</i></small></td></tr>"; // Tampilkan catatan
                            }
                            echo "</table>"; // Tutup tabel
                        } else {
                            echo "<p class='text-info'>Tidak ada data untuk tanggal ini.</p>"; // Tampilkan pesan tidak ada data
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>