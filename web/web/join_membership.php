<?php
session_start();
include 'koneksi.php'; // 🔥 WAJIB

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
  echo 'nologin';
  exit;
}

// AMBIL DATA SESSION
$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

// AMBIL DATA POST
$service = $_POST['service'];
$package = $_POST['package'];
$price   = $_POST['price'];
$date    = $_POST['date'];
$time    = $_POST['time'];

// HITUNG DURASI
$months = 0;
if (str_contains($package, '1 Bulan')) $months = 1;
elseif (str_contains($package, '3 Bulan')) $months = 3;
elseif (str_contains($package, '6 Bulan')) $months = 6;
elseif (str_contains($package, '5 Sesi')) $months = 1;
elseif (str_contains($package, '10 Sesi')) $months = 2;

$expired_date = date('Y-m-d', strtotime("+$months month", strtotime($date)));

// QUERY INSERT
$query = mysqli_query($conn, "
  INSERT INTO membership
  (user_id, username, service, package, price, booking_date, booking_time, expired_date, status)
  VALUES
  ('$user_id','$username','$service','$package','$price','$date','$time','$expired_date','AKTIF')
");

if ($query) {
  echo 'success';
} else {
  echo 'error';
}
