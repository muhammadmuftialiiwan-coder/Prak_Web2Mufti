<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, 
  "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

if (mysqli_num_rows($query) > 0) {
  $row = mysqli_fetch_assoc($query);

  // 🔥 SIMPAN TERPISAH (INI KUNCINYA)
  $_SESSION['user_id']  = $row['id'];
  $_SESSION['username'] = $row['username'];

  echo 'success';
} else {
  echo 'error';
}
