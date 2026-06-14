<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-body">
				<div class="card-block">
					<h3>Dashboard Admin</h3>
				</div>
			</div>
		</div>
	</div>
</div>
<section id="chartjs-line-charts">
	<div class="row">
		<div class="col-xs-12">
			<div class="card" style="padding-bottom: 50px">
				<div class="card-header">
					<h4 class="card-title">Statistik pengunjung</h4> 
					<a class="heading-elements-toggle"><i class="icon-ellipsis font-medium-3"></i></a>
					<div class="heading-elements">
						<ul class="list-inline mb-0">
							<li><a data-action="collapse"><i class="icon-minus4"></i></a></li>
							<li><a data-action="expand"><i class="icon-expand2"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="card-body collapse in">
					<div class="card-block chartjs">
						<canvas id="line-chart" height="500"></canvas> 
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php 
    for ($i=1; $i <=12 ; $i++) { // Looping untuk 12 bulan
        ?>
        <input type="hidden" value="<?php echo mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM `antrian` WHERE YEAR(tgl_masuk) = '".date('Y-m-d')."' and MONTH(tgl_masuk) = '".$i."'")) ?>" id="ke<?php echo $i ?>"> 
        <?php
    }// Input hidden untuk setiap bulan, berisi jumlah antrian per bulan
 ?>
 
<script src="../assets/app-assets/js/core/libraries/jquery.min.js" type="text/javascript"></script> 
<script src="../assets/app-assets/vendors/js/charts/chart.min.js" type="text/javascript"></script> 
<script>
// ------------------------------
$(window).on("load", function(){ // Saat window load

    //Get the context of the Chart canvas element we want to select
    var ctx = $("#line-chart"); // Canvas element

    // Chart Options
    var chartOptions = {
        responsive: true, // Responsif
        maintainAspectRatio: false, // Tidak maintain aspect ratio
        legend: {
            position: 'bottom', // Posisi legend di bawah
        },
        hover: {
            mode: 'label' // Mode hover label
        },
        scales: {
            xAxes: [{
                display: true, // Tampilkan xAxes
                gridLines: {
                    color: "#f3f3f3", // Warna grid lines
                    drawTicks: false, // Tidak draw ticks
                },
                
            }],
            yAxes: [{
                display: true, // Tampilkan yAxes
                gridLines: {
                    color: "#f3f3f3", // Warna grid lines
                    drawTicks: false, // Tidak draw ticks
                },

            }]
        },
        title: {
            display: true, // Tampilkan title
            text: 'Pengunjung Pasien Pertahun' // Teks title
        }
    };

    // Chart Data
    var chartData = {
        labels: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli","Agustus","September","Oktober","November","Desember"], // Label bulan
        datasets: [{
            label: "Pengunjung Semester 5 ", // Label dataset
            data: [$("#ke1").val(),$("#ke2").val(),$("#ke3").val(),$("#ke4").val(),$("#ke5").val(),$("#ke6").val(),$("#ke7").val(),$("#ke8").val(),$("#ke9").val(),$("#ke10").val(),$("#ke11").val(),$("#ke12").val()], // Data dari input hidden
            fill: false, // Tidak fill

            borderColor: "#673AB7", // Warna border
            pointBorderColor: "#673AB7", // Warna point border
            pointBackgroundColor: "#FFF", // Warna point background
            pointBorderWidth: 2, // Lebar point border
            pointHoverBorderWidth: 2, // Lebar point hover border
            pointRadius: 4, // Radius point
        }]
    };

    var config = {
        type: 'line', // Tipe chart line

        // Chart Options
        options : chartOptions, // Opsi chart

        data : chartData // Data chart
    };

    // Create the chart
    var lineChart = new Chart(ctx, config); // Buat chart
});
</script>