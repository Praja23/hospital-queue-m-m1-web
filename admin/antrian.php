<?php 
include "../config/koneksi.php"; // Menginclude file koneksi database
@session_start(); // Memulai session
if (@$_SESSION['id_user'] == null) { // Jika session id_user tidak ada (belum login)
    ?>
    <script>window.location.href="../index.php"</script> 
    <?php
}
?>

<section id="basic-examples">
    <div class="row">
        <div class="col-xs-12 mt-1 mb-3">
            <h4 class="">
                List Antrian
            </h4>
            <span class="pull-right">Total pengunjung hari ini : <b style="font-weight: bolder"><?php echo mysqli_num_rows(mysqli_query($koneksi,"select * from antrian where tgl_masuk = '".date('Y-m-d')."'")) ?></b></span> 
            <p>
                Admin dapat memproses data pasien yang telah antri.
            </p>
            <hr>
        </div>
        <div class="col-xs-12">
        </div>
    </div>
    <br>
    <link rel="stylesheet" type="text/css" href="../assets/style.css"> 
    <div class="row" style="margin-top: -30px;">
        <div class="col-md-8">
            <div class="card">
                <div class="card-footer" style="margin-bottom: -30px;">
                    <h3 class="">Daftar antrian</h3>
                </div>
                <div class="container">
                    <div class="card-body">
                        <div class="table-responsive m-t-40" style="margin-bottom: 15px;">
                            <table cellspacing="0" class="display nowrap table table-hover table-striped table-bordered tableku" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>NO RM</th>
                                        <th>Nama Pasien</th>
                                        <th>Jam Masuk</th> <!-- Tambah kolom jam -->
                                        <th class="text-sm-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="isi">
                                    <?php 
                                    $no = 0; // Inisialisasi nomor urut
                                    $query = mysqli_query($koneksi,"SELECT antrian.*, pasien.no_rm, pasien.nama_lengkap, TIME(antrian.waktu_masuk) AS jam_masuk FROM antrian INNER JOIN pasien ON pasien.id_pasien = antrian.id_pasien WHERE antrian.tgl_masuk = '".date('Y-m-d')."' AND status = 'Menunggu' ORDER BY no_antrian ASC"); // Query ambil data antrian hari ini yang statusnya Menunggu
                                    
                                    if (mysqli_num_rows($query) == 0) { // Jika tidak ada antrian
                                        echo "<tr><td colspan='5' class='text-center'>Tidak ada antrian menunggu</td></tr>"; // Tampilkan pesan
                                    } else {
                                        while ($data = mysqli_fetch_array($query)) { // Looping data antrian
                                            $no++;
                                            ?>
                                            <tr>
                                                <td><?php echo $no ?></td> 
                                                <td><?php echo $data['no_rm'] ?></td>
                                                <td><?php echo $data['nama_lengkap'] ?></td> 
                                                <td><?php echo $data['jam_masuk'] ?></td> <!-- Tampilkan cuma jam -->
                                                <td class="text-sm-center">
                                                    <?php if ($no==1): ?>
                                                        <a href="proses.php?id=<?php echo $data['id_antrian'] ?>" class="btn btn-outline-success">Proses Pasien</a> <!--TOMBOL PROSES YANG DITEKAN ADMIN -->
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Menunggu</span> 
                                                    <?php endif ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <?php 
            $pasien_query = mysqli_query($koneksi,"SELECT antrian.*, pasien.no_rm, pasien.nama_lengkap, TIME(antrian.waktu_masuk) AS jam_masuk FROM antrian INNER JOIN pasien ON pasien.id_pasien = antrian.id_pasien WHERE status='Proses' LIMIT 1"); // Query ambil pasien yang sedang diproses
            $pasien = mysqli_fetch_array($pasien_query); // Ambil data pasien
            ?>
            <div class="card">
                <div class="card-header">
                    <h3>Pasien saat ini</h3>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        <?php if ($pasien && !empty($pasien)): ?> 
                            <span>No antri : <b><?php echo isset($pasien['no_antrian']) ? $pasien['no_antrian'] : 'N/A' ?></b></span><br><br> 
                            <span>Nama Lengkap : <b><?php echo isset($pasien['nama_lengkap']) ? $pasien['nama_lengkap'] : 'N/A' ?></b></span><br><br> 
                            <span>No Rm : <b><?php echo isset($pasien['no_rm']) ? $pasien['no_rm'] : 'N/A' ?></b></span><br><br> 
                            <span>Jam Masuk : <b><?php echo isset($pasien['jam_masuk']) ? $pasien['jam_masuk'] : 'N/A' ?></b></span><br><br> <!-- Tambah jam -->
                            <?php if (isset($pasien['no_antrian']) && $pasien['no_antrian'] !== null): ?> 
                                <a href="?p=l&act=batal&id=<?php echo $pasien['id_antrian'] ?>" class="btn btn-outline-warning">Pass</a> 
                                <button class="btn btn-outline-primary" data-toggle="modal" data-target="#selesai">Selesai</button> 
                            <?php endif ?>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <h5><i class="fa fa-info-circle"></i> Informasi</h5>
                                Tidak ada pasien yang sedang diproses saat ini. 
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Selesai -->
<div class="modal fade text-xs-left" id="selesai" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="myModalLabel1">Masukan Riwayat Pasien</h4>
            </div>
            <form action="" method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Gigi</label>
                                <input type="text" class="form-control" name="gigi" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Diagnosa</label>
                                <input type="text" class="form-control" name="diagnosa" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Alergi</label>
                                <input type="text" class="form-control" name="alergi" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Kendala Alergi</label>
                                <input type="text" class="form-control" name="kendala" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Anamnesa</label>
                                <input type="text" class="form-control" name="anamnesa" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Tindakan</label>
                                <input type="text" class="form-control" name="tindakan" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Obat</label>
                                <input type="text" class="form-control" name="obat" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                            <div class="form-group">
                                <label for="">Rincian Obat</label>
                                <input type="text" class="form-control" name="rincian" placeholder="Masukan text" required autocomplete="off"> 
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-danger" data-dismiss="modal">Batal</button> 
                    <button class="btn btn-outline-primary" name="submit" id="btnajukan">Submit Riwayat</button> 
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
// Handle aksi batal/pass
if (isset($_GET['act']) && $_GET['act'] == 'batal') { // Jika act adalah batal
    if (isset($_GET['id']) && !empty($_GET['id'])) { // Jika id ada
        $id_antrian = mysqli_real_escape_string($koneksi, $_GET['id']); // Escape string untuk keamanan
        $update_query = mysqli_query($koneksi, "UPDATE antrian SET status = 'Pass' WHERE id_antrian = '$id_antrian'"); // Update status antrian menjadi Pass
        
        if ($update_query) { // Jika update berhasil
            ?>
            <script>
                alert('Berhasil membatalkan proses'); // Tampilkan alert
                window.location.href="admin.php?p=l"; // Redirect ke halaman list antrian
            </script>
            <?php
        } else {
            ?>
            <script>
                alert('Gagal membatalkan proses: <?php echo mysqli_error($koneksi); ?>'); // Tampilkan alert error
                window.location.href="admin.php?p=l"; // Redirect ke halaman list antrian
            </script>
            <?php
        }
    }
}

// Handle form submit riwayat dengan catatan waktu
if (isset($_POST['submit'])) { // Jika form submit riwayat diklik
    $pasien_query = mysqli_query($koneksi, "SELECT antrian.*, pasien.no_rm, pasien.nama_lengkap FROM antrian INNER JOIN pasien ON pasien.id_pasien = antrian.id_pasien WHERE status='Proses' LIMIT 1"); // Ambil data pasien yang sedang diproses
    $pasien = mysqli_fetch_array($pasien_query); // Fetch data pasien
    
    if ($pasien && !empty($pasien)) { // Jika ada pasien
        $gigi = mysqli_real_escape_string($koneksi, $_POST['gigi']); // Escape input gigi
        $diagnosa = mysqli_real_escape_string($koneksi, $_POST['diagnosa']); // Escape input diagnosa
        $alergi = mysqli_real_escape_string($koneksi, $_POST['alergi']); // Escape input alergi
        $anamnesa = mysqli_real_escape_string($koneksi, $_POST['anamnesa']); // Escape input anamnesa
        $tindakan = mysqli_real_escape_string($koneksi, $_POST['tindakan']); // Escape input tindakan
        $obat = mysqli_real_escape_string($koneksi, $_POST['obat']); // Escape input obat
        $kendala = mysqli_real_escape_string($koneksi, $_POST['kendala']); // Escape input kendala
        $rincian = mysqli_real_escape_string($koneksi, $_POST['rincian']); // Escape input rincian
        
        // Catet waktu selesai saat submit
        $waktu_selesai = date('Y-m-d H:i:s'); // Waktu selesai sekarang
        $waktu_mulai = $pasien['waktu_masuk']; // Waktu mulai dari data antrian
        $waktu_antrian = (strtotime($waktu_selesai) - strtotime($waktu_mulai)) / 60; // Hitung waktu antrian dalam menit
        
        $insert_riwayat = mysqli_query($koneksi, "
            INSERT INTO riwatat 
            (id_riwayat, id_pasien, tgl_periksa, gigi, diagnosa, alergi, kendala, anamnesa, tindakan, obat, rincian) 
            VALUES 
            (NULL, '".$pasien['id_pasien']."', '".date('Y-m-d')."', '$gigi', '$diagnosa', '$alergi', '$kendala', '$anamnesa', '$tindakan', '$obat', '$rincian')
        "); // Insert data riwayat
        
        $update_antrian = mysqli_query($koneksi, "UPDATE antrian SET status = 'Done', waktu_selesai = '$waktu_selesai' WHERE id_antrian = '".$pasien['id_antrian']."'"); // Update status antrian menjadi Done dan set waktu selesai
        
        if ($insert_riwayat && $update_antrian) { // Jika kedua query berhasil
            // Simpan waktu antrian ke session
            $_SESSION['waktu_antrian'] = $waktu_antrian; // Simpan waktu antrian ke session
            $_SESSION['berhasil'] = 'Data riwayat berhasil disimpan dan antrian selesai diproses'; // Set session berhasil
            ?>
            <script>    
                window.location.href="admin.php?p=l"; // Redirect ke halaman list antrian
            </script>
            <?php
        } else {
            $_SESSION['error'] = 'Gagal menyimpan riwayat: ' . mysqli_error($koneksi); // Set session error
            ?>
            <script>    
                window.location.href="admin.php?p=l"; // Redirect ke halaman list antrian
            </script>
            <?php
        }
    } else {
        $_SESSION['error'] = 'Tidak ada pasien yang sedang diproses.'; // Set session error
        ?>
        <script>    
            window.location.href="admin.php?p=l"; // Redirect ke halaman list antrian
        </script>
        <?php
    }
}
?>