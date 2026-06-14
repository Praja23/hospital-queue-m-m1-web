<?php 
include "../config/koneksi.php";
@session_start();
if (@$_SESSION['id_user'] == null) {
    ?>
    <script>window.location.href="../index.php"</script>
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
                    <input type="date" name="tanggal" value="<?php echo @$_GET['tanggal'] ?: date('Y-m-d'); ?>" class="form-control" style="width: 200px; display: inline;">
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
                    $mode = @$_GET['mode'] ?: 'all';
                    $tanggal = @$_GET['tanggal'] ?: date('Y-m-d');
                    $url = "http://localhost:5000/api/analisis";
                    if ($mode == 'day') {
                        $url .= "?tanggal=" . urlencode($tanggal);
                    }
                    
                    $json = @file_get_contents($url);
                    $data = json_decode($json, true);

                    if (!$data || isset($data['error'])) {
                        echo "<p class='text-danger'>Error: Data tidak tersedia atau API bermasalah. Pastikan API jalan di http://localhost:5000/api/analisis.</p>";
                    } else {
                        // Cek apakah data pasien kosong
                        if (($data['total_pasien'] ?? 0) == 0) {
                            echo "<p class='text-info'>Tidak ada data untuk tanggal ini.</p>";
                        } else {
                            echo "<table class='table table-hover table-striped table-bordered'>";
                            echo "<tr><td>Tanggal</td><td>" . htmlspecialchars($data['tanggal'] ?? 'N/A') . "</td></tr>";
                            echo "<tr><td>Total Pasien</td><td>" . htmlspecialchars($data['total_pasien'] ?? 0) . "</td></tr>";
                            echo "<tr><td>Distribusi Status</td><td>";
                            $status_data = $data['distribusi_status'] ?? [];
                            foreach ($status_data as $status => $jumlah) {
                                echo htmlspecialchars("$status: $jumlah") . "<br>";
                            }
                            echo "</td></tr>";
                            echo "<tr><td>Probabilitas Sistem Kosong</td><td>" . number_format(($data['probabilitas_kosong'] ?? 0) * 100, 2) . "%</td></tr>";
                            echo "<tr><td>Utilisasi Server</td><td>" . number_format($data['utilisasi_server'] ?? 0, 3) . "</td></tr>";
                            echo "<tr><td>Panjang Antrian Rata-rata</td><td>" . number_format($data['panjang_antrian_rata_rata'] ?? 0, 3) . "</td></tr>";
                            echo "<tr><td>Panjang Sistem Rata-rata</td><td>" . number_format($data['panjang_sistem_rata_rata'] ?? 0, 3) . "</td></tr>";
                            echo "<tr><td>Waktu Tunggu Antrian Rata-rata (menit)</td><td>" . number_format($data['waktu_tunggu_antrian_rata_rata'] ?? 0, 3) . "</td></tr>";
                            echo "<tr><td>Waktu Tunggu Total Rata-rata (menit)</td><td>" . number_format($data['waktu_tunggu_total_rata_rata'] ?? 0, 3) . "</td></tr>";
                            echo "</table>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>