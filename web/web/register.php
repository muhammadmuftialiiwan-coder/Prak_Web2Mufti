<?php
session_start();
include 'koneksi.php'; // 🔴 WAJIB ADA

// VALIDASI REQUEST
if (!isset($_POST['username']) || !isset($_POST['password'])) {
  echo 'invalid';
  exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

// VALIDASI KOSONG
if ($username == '' || $password == '') {
  echo 'empty';
  exit;
}

// CEK USERNAME SUDAH ADA
$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
  echo 'exists';
  exit;
}

// SIMPAN USER BARU
$query = mysqli_query($conn, 
  "INSERT INTO users (username, password) VALUES ('$username', '$password')"
);

if ($query) {
  echo 'success';
} else {
  echo 'error';
}
