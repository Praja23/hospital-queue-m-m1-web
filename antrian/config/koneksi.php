<?php
$koneksi = mysqli_connect("localhost", "root", "", "antrian");
date_default_timezone_set('Asia/Jakarta'); // Set time zone PHP ke WIB
mysqli_query($koneksi, "SET time_zone = '+07:00';"); // Set time zone MySQL
?>