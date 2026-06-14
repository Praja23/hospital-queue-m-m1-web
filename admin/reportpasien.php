<!--- Bagian untuk laporan data pasien --->
<section id="basic-examples">
  <div class="row">
    <div class="col-xs-12 mt-1 mb-3">
      <h4 class="">
        Report data pasien
      </h4>
      <p>
        Admin dapat mengeksport data pasien disini.
      </p>
      <hr>
    </div>
  </div>
  <br>
  <!--- Menghubungkan file CSS untuk styling --->
  <link rel="stylesheet" type="text/css" href="../assets/style.css">
  <div class="row" style="margin-top: -30px;">
   <div class="col-sm-12">
    <div class="card">
      <div class="card-block">
        <div class="table-responsive m-t-40" style="margin-bottom: 15px;">
          <h3>Data Pasien</h3>
          <!--- Tabel untuk menampilkan data pasien --->
          <table cellspacing="0" class="display nowrap table table-hover table-striped table-bordered " id="example23" width="100%">
            <thead>
              <tr>
                <th>#</th>
                <th>No RM</th>
                <th>KTP</th>
                <th>Nama</th>
                <th>No Handphone</th>
                <th>Tempat Tanggal lahir</th>
                <!--- Kolom tanggal masuk pasien --->
                <th class="text-sm-center">Tanggal Masuk</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no  = 0;
              // Query untuk mengambil semua data pasien dari database
              $query = mysqli_query($koneksi,"select * from pasien order by id_pasien desc");
              // Looping untuk menampilkan setiap data pasien
              while ($data = mysqli_fetch_array($query)) {
                $no++;
                ?>
                <!--- Baris data pasien --->
                <tr>
                  <td><?php echo $no; ?></td>
                  <td><?php echo $data['no_rm'] ?></td>
                  <td><?php echo $data['no_ktp'] ?></td>
                  <td><?php echo $data['nama_lengkap'] ?></td>
                  <td><?php echo $data['no_hp'] ?></td>
                  <!--- Menampilkan tempat dan tanggal lahir dalam format yang rapi --->
                  <td><?php echo $data['tempat'].' , '.date('d-m-Y',strtotime($data['tgl_lahir'])) ?></td>
                  <!--- Menampilkan tanggal masuk dalam format Indonesia --->
                  <td><?php echo date('d-m-Y',strtotime($data['tgl_masuk'])) ?></td>
                </tr>
                <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</section>